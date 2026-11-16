<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Client\RequestException;

class PaystackService
{
  protected string $secret;
  protected string $publicKey;
  protected string $baseUrl;

  public function __construct()
  {
    $this->secret = config('services.paystack.secret_key');
    $this->publicKey = config('services.paystack.public_key', '');
    $this->baseUrl = 'https://api.paystack.co';
  }

  /**
   * Initialize a payment with Paystack
   */
  public function initializePayment(?User $user, Model $payable, float $amount, array $metadata = [], ?int $invoiceId = null): array
  {
    $reference = (string) Str::uuid();

    // Guest checkout (e.g. live training without an account): contact
    // details travel in $metadata['guest'] and are stored on the payment.
    $guest = $metadata['guest'] ?? null;
    unset($metadata['guest']);
    $email = $user?->email ?? ($guest['email'] ?? null);

    // Determine currency from payable if it has a currency property
    $currency = 'NGN';
    if (isset($payable->currency)) {
      $currency = $payable->currency;
    }
    $currency = $metadata['currency'] ?? $currency;

    // Create payment record
    $payment = Payment::create([
      'user_id' => $user?->id,
      'payable_type' => get_class($payable),
      'payable_id' => $payable->id,
      'invoice_id' => $invoiceId,
      'meta' => $guest,
      'amount' => $amount,
      'currency' => $currency,
      'reference' => $reference,
      'gateway' => 'paystack',
      'status' => 'pending',
      'provider' => 'paystack',
      'provider_reference' => $reference,
    ]);

    try {
      /** @var Response $response */
      $response = Http::withToken($this->secret)
        ->acceptJson()
        ->timeout(30)
        ->retry(3, 200, fn ($exception) => $exception instanceof \Illuminate\Http\Client\ConnectionException, throw: false)
        ->post("{$this->baseUrl}/transaction/initialize", [
          'email' => $email,
          'amount' => $amount * 100, // Paystack expects amount in kobo/cents
          'reference' => $reference,
          'callback_url' => route('payment.callback', ['reference' => $reference]),
          'currency' => $currency,
          'metadata' => array_merge($metadata, [
            'user_id' => $user?->id,
            'payable_type' => get_class($payable),
            'payable_id' => $payable->id,
          ]),
        ]);

      if ($response->successful()) {
        $data = $response->json('data');

        return [
          'status' => true,
          'authorization_url' => $data['authorization_url'],
          'access_code' => $data['access_code'],
          'reference' => $reference,
        ];
      }

      Log::error('Paystack initialization failed', [
        'response' => $response->json(),
        'reference' => $reference,
      ]);

      $payment->update(['status' => 'failed']);

      return [
        'status' => false,
        'message' => 'Payment initialization failed',
        'reference' => $reference,
      ];
    } catch (\Exception $e) {
      Log::error('Paystack initialization error', [
        'error' => $e->getMessage(),
        'reference' => $reference,
      ]);

      $payment->update(['status' => 'failed']);

      return [
        'status' => false,
        'message' => 'Payment initialization error',
        'reference' => $reference,
      ];
    }
  }

  /**
   * Verify a payment with Paystack
   */
  public function verify(string $reference): bool
  {
    /** @var Response $response */
    $response = Http::withToken($this->secret)
      ->acceptJson()
      ->timeout(10)
      ->retry(3, 200, fn ($exception) => $exception instanceof \Illuminate\Http\Client\ConnectionException, throw: false)
      ->get("{$this->baseUrl}/transaction/verify/{$reference}");

    if ($response->failed()) {
      Log::warning('Paystack verification failed', [
        'reference' => $reference,
        'status' => $response->status(),
      ]);
      return false;
    }

    $data = $response->json('data');

    if (!$data) {
      Log::warning('Paystack verification: no data returned', [
        'reference' => $reference,
      ]);
      return false;
    }

    $payment = Payment::where('reference', $reference)->first();

    if (!$payment) {
      Log::warning('Payment not found for reference', [
        'reference' => $reference,
      ]);
      return false;
    }

    if (($data['status'] ?? null) === 'success') {
      $payment->update([
        'status' => 'success',
        'paid_at' => now(),
        'provider_reference' => $data['reference'] ?? $reference,
      ]);

      if ($payment->invoice_id) {
        // Payment was initiated against an existing invoice (e.g. from the
        // invoice page's "Pay Now" button) - mark that same invoice paid
        // instead of creating a duplicate one.
        $invoice = Invoice::find($payment->invoice_id);

        if ($invoice && $invoice->status !== 'paid') {
          $invoice->update([
            'payment_id' => $payment->id,
            'payment_method' => 'card',
            'status' => 'paid',
            'paid_at' => now(),
          ]);
        }
      } else {
        // No pre-existing invoice - create one for this successful payment
        InvoiceService::create($payment);
      }

      Log::info('Payment verified successfully', [
        'reference' => $reference,
        'amount' => $data['amount'] ?? 0,
      ]);

      return true;
    }

    $payment->update([
      'status' => 'failed',
    ]);

    Log::warning('Payment verification failed', [
      'reference' => $reference,
      'paystack_status' => $data['status'] ?? 'unknown',
    ]);

    return false;
  }

  /**
   * Create a payment recipient (for transfers)
   */
  public function createRecipient(string $name, string $accountNumber, string $bankCode, string $currency = 'NGN'): array
  {
    try {
      /** @var Response $response */
      $response = Http::withToken($this->secret)
        ->acceptJson()
        ->timeout(30)
        ->post("{$this->baseUrl}/transferrecipient", [
          'type' => 'nuban',
          'name' => $name,
          'account_number' => $accountNumber,
          'bank_code' => $bankCode,
          'currency' => $currency,
        ]);

      if ($response->successful()) {
        $data = $response->json('data');

        return [
          'status' => true,
          'recipient_code' => $data['recipient_code'],
          'data' => $data,
        ];
      }

      return [
        'status' => false,
        'message' => 'Failed to create recipient',
        'error' => $response->json(),
      ];
    } catch (\Exception $e) {
      Log::error('Paystack recipient creation error', [
        'error' => $e->getMessage(),
        'name' => $name,
      ]);

      return [
        'status' => false,
        'message' => 'Recipient creation error',
      ];
    }
  }

  /**
   * Initiate a transfer
   */
  public function initiateTransfer(string $recipientCode, float $amount, string $reason = ''): array
  {
    $reference = 'TRANSFER-' . Str::uuid();

    try {
      /** @var Response $response */
      $response = Http::withToken($this->secret)
        ->acceptJson()
        ->timeout(30)
        ->post("{$this->baseUrl}/transfer", [
          'source' => 'balance',
          'reason' => $reason ?: 'Transfer from Albert and Wand Consultancy',
          'amount' => $amount * 100, // Convert to kobo
          'recipient' => $recipientCode,
          'reference' => $reference,
        ]);

      if ($response->successful()) {
        $data = $response->json('data');

        return [
          'status' => true,
          'transfer_code' => $data['transfer_code'],
          'reference' => $reference,
          'data' => $data,
        ];
      }

      return [
        'status' => false,
        'message' => 'Transfer initiation failed',
        'error' => $response->json(),
      ];
    } catch (\Exception $e) {
      Log::error('Paystack transfer initiation error', [
        'error' => $e->getMessage(),
        'recipient' => $recipientCode,
      ]);

      return [
        'status' => false,
        'message' => 'Transfer initiation error',
      ];
    }
  }

  /**
   * Get list of banks
   */
  public function getBanks(): array
  {
    try {
      /** @var Response $response */
      $response = Http::withToken($this->secret)
        ->acceptJson()
        ->timeout(10)
        ->get("{$this->baseUrl}/bank", [
          'currency' => 'NGN',
        ]);

      if ($response->successful()) {
        return $response->json('data') ?? [];
      }

      return [];
    } catch (\Exception $e) {
      Log::error('Paystack banks fetch error', [
        'error' => $e->getMessage(),
      ]);

      return [];
    }
  }

  /**
   * Resolve bank account
   */
  public function resolveAccount(string $accountNumber, string $bankCode): array
  {
    try {
      /** @var Response $response */
      $response = Http::withToken($this->secret)
        ->acceptJson()
        ->timeout(10)
        ->get("{$this->baseUrl}/bank/resolve", [
          'account_number' => $accountNumber,
          'bank_code' => $bankCode,
        ]);

      if ($response->successful()) {
        $data = $response->json('data');

        return [
          'status' => true,
          'account_name' => $data['account_name'] ?? '',
          'data' => $data,
        ];
      }

      return [
        'status' => false,
        'message' => 'Account resolution failed',
        'error' => $response->json(),
      ];
    } catch (\Exception $e) {
      Log::error('Paystack account resolution error', [
        'error' => $e->getMessage(),
        'account_number' => $accountNumber,
      ]);

      return [
        'status' => false,
        'message' => 'Account resolution error',
      ];
    }
  }

  /**
   * Get payment history for a user
   */
  public function getUserPaymentHistory(User $user): \Illuminate\Database\Eloquent\Collection
  {
    return Payment::where('user_id', $user->id)
      ->where('gateway', 'paystack')
      ->with(['payable'])
      ->orderBy('created_at', 'desc')
      ->get();
  }

  /**
   * Refund a payment
   */
  public function refund(Payment $payment, float $amount = null): array
  {
    if ($payment->status !== 'success') {
      return [
        'status' => false,
        'message' => 'Only successful payments can be refunded',
      ];
    }

    $refundAmount = $amount ?? $payment->amount;

    try {
      /** @var Response $response */
      $response = Http::withToken($this->secret)
        ->acceptJson()
        ->timeout(30)
        ->post("{$this->baseUrl}/refund", [
          'transaction' => $payment->provider_reference,
          'amount' => $refundAmount * 100, // Convert to kobo
        ]);

      if ($response->successful()) {
        $data = $response->json('data');

        // Update payment record
        $payment->update([
          'status' => 'refunded',
          'refunded_at' => now(),
        ]);

        return [
          'status' => true,
          'refund_data' => $data,
        ];
      }

      return [
        'status' => false,
        'message' => 'Refund failed',
        'error' => $response->json(),
      ];
    } catch (\Exception $e) {
      Log::error('Paystack refund error', [
        'error' => $e->getMessage(),
        'payment_id' => $payment->id,
      ]);

      return [
        'status' => false,
        'message' => 'Refund error',
      ];
    }
  }
}
