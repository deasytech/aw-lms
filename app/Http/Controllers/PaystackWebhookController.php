<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Enrollment;
use App\Services\PaystackService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaystackWebhookController extends Controller
{
    protected PaystackService $paystackService;

    public function __construct(PaystackService $paystackService)
    {
        $this->paystackService = $paystackService;
    }

    public function handle(Request $request)
    {
        if (!$this->isValidSignature($request)) {
            Log::warning('Invalid Paystack webhook signature');
            return response()->json(['error' => 'Invalid signature'], 401);
        }

        $payload = $request->all();
        $event = $payload['event'] ?? null;
        $data = $payload['data'] ?? [];

        if (!$event || !$data) {
            return response()->json(['status' => 'ignored']);
        }

        return match ($event) {
            'charge.success' => $this->handleChargeSuccess($data),
            'refund.processed' => $this->handleRefund($data),
            default => response()->json(['status' => 'ignored']),
        };
    }

    protected function handleChargeSuccess(array $data)
    {
        return DB::transaction(function () use ($data) {
            $reference = $data['reference'];

            // Use PaystackService to verify and process the payment
            $verified = $this->paystackService->verify($reference);

            if (!$verified) {
                Log::warning('Paystack webhook: payment verification failed', [
                    'reference' => $reference,
                ]);
                return response()->json(['status' => 'verification_failed'], 400);
            }

            $payment = Payment::where('reference', $reference)->lockForUpdate()->first();

            if (!$payment) {
                return response()->json(['status' => 'payment_not_found']);
            }

            // Idempotency check
            if ($payment->status === 'success') {
                return response()->json(['status' => 'already_processed']);
            }

            $this->unlockEnrollment($payment);

            return response()->json(['status' => 'processed']);
        });
    }

    protected function handleRefund(array $data)
    {
        return DB::transaction(function () use ($data) {
            $reference = $data['transaction']['reference'] ?? null;

            if (!$reference) {
                return response()->json(['status' => 'invalid_refund']);
            }

            $payment = Payment::where('reference', $reference)->lockForUpdate()->first();

            if (!$payment) {
                return response()->json(['status' => 'payment_not_found']);
            }

            if ($payment->refunded_at) {
                return response()->json(['status' => 'already_refunded']);
            }

            // Use PaystackService to process refund
            $refundResult = $this->paystackService->refund($payment);

            if (!$refundResult['status']) {
                Log::warning('Paystack webhook: refund processing failed', [
                    'reference' => $reference,
                    'error' => $refundResult['message'] ?? 'Unknown error',
                ]);
                return response()->json(['status' => 'refund_failed'], 400);
            }

            $this->revokeEnrollment($payment);

            return response()->json(['status' => 'refunded']);
        });
    }

    protected function unlockEnrollment(Payment $payment): void
    {
        if ($payment->payable_type === \App\Models\Course::class) {
            Enrollment::firstOrCreate([
                'user_id' => $payment->user_id,
                'course_id' => $payment->payable_id,
            ]);
        }
    }

    protected function revokeEnrollment(Payment $payment): void
    {
        if ($payment->payable_type === \App\Models\Course::class) {
            Enrollment::where([
                'user_id' => $payment->user_id,
                'course_id' => $payment->payable_id,
            ])->delete();
        }
    }

    protected function isValidSignature(Request $request): bool
    {
        $signature = $request->header('x-paystack-signature');

        if (!$signature) {
            return false;
        }

        $computed = hash_hmac(
            'sha512',
            $request->getContent(),
            config('services.paystack.secret_key')
        );

        return hash_equals($computed, $signature);
    }
}
