<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\User;
use App\Services\PaystackService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
  protected PaystackService $paystackService;

  public function __construct(PaystackService $paystackService)
  {
    $this->paystackService = $paystackService;
  }

  /**
   * Initialize payment for a course
   */
  public function initializeCoursePayment(Request $request, Course $course)
  {
    /** @var \App\Models\User $user */
    $user = Auth::user();

    Log::info('Payment initialization route hit', [
      'course_id' => $course->id,
      'course_slug' => $course->slug,
      'authenticated' => (bool) $user,
      'user_id' => $user?->id,
    ]);

    if (!$user) {
      Log::warning('Payment initialization blocked: user not authenticated', [
        'course_id' => $course->id,
      ]);
      return redirect()->route('login')->with('error', 'Please login to continue with payment.');
    }

    // Validate that the user can purchase this course
    $existingEnrollment = $user->enrollments()->where('course_id', $course->id)->first();
    if ($existingEnrollment) {
      Log::info('Payment initialization skipped: existing enrollment found', [
        'course_id' => $course->id,
        'user_id' => $user->id,
        'enrollment_id' => $existingEnrollment->id,
      ]);
      return redirect()->back()->with('error', 'You are already enrolled in this course.');
    }

    $amount = $course->price;

    // Initialize payment with Paystack
    $paymentResult = $this->paystackService->initializePayment(
      $user,
      $course,
      $amount,
      [
        'course_title' => $course->title,
        'course_id' => $course->id,
      ]
    );

    if ($paymentResult['status']) {
      Log::info('Payment initialization successful, redirecting to Paystack', [
        'course_id' => $course->id,
        'user_id' => $user->id,
        'reference' => $paymentResult['reference'] ?? null,
        'authorization_url' => $paymentResult['authorization_url'] ?? null,
      ]);
      // Redirect to Paystack payment page
      return redirect()->away($paymentResult['authorization_url']);
    } else {
      Log::error('Payment initialization failed', [
        'user_id' => $user->id,
        'course_id' => $course->id,
        'error' => $paymentResult['message'] ?? 'Unknown error',
      ]);

      return redirect()->back()->with('error', 'Payment initialization failed. Please try again.');
    }
  }

  /**
   * Handle payment callback from Paystack
   */
  public function handlePaymentCallback(Request $request)
  {
    $reference = $request->query('reference');

    Log::info('Payment callback hit', [
      'reference' => $reference,
      'query' => $request->query(),
    ]);

    if (!$reference) {
      Log::warning('Payment callback missing reference');
      return redirect()->route('courses.index')->with('error', 'Invalid payment reference.');
    }

    // Get the payment record to find the course
    $payment = Payment::where('reference', $reference)->first();

    Log::info('Payment record fetched for callback', [
      'reference' => $reference,
      'payment_found' => (bool) $payment,
      'payment_id' => $payment?->id,
      'payable_id' => $payment?->payable_id,
      'user_id' => $payment?->user_id,
    ]);

    // Verify the payment
    $verified = $this->paystackService->verify($reference);

    Log::info('Payment verification completed', [
      'reference' => $reference,
      'verified' => $verified,
    ]);

    if ($verified) {
      if ($payment && $payment->user_id && $payment->payable_id) {
        $enrollment = Enrollment::firstOrCreate(
          [
            'user_id' => $payment->user_id,
            'course_id' => $payment->payable_id,
          ],
          [
            'progress' => 0,
          ],
        );

        Log::info('Enrollment ensured after successful payment', [
          'reference' => $reference,
          'enrollment_id' => $enrollment->id,
          'user_id' => $payment->user_id,
          'course_id' => $payment->payable_id,
        ]);
      }

      // Get the course from the payment record
      $courseId = $payment->payable_id ?? null;

      if ($courseId) {
        $course = Course::find($courseId);
        Log::info('Resolved course after payment', [
          'reference' => $reference,
          'course_id' => $courseId,
          'course_found' => (bool) $course,
          'slug' => $course?->slug,
        ]);
        if ($course) {
          return redirect()->route('courses.view', $course->slug)
            ->with('enrollment_success', true)
            ->with('success_message', 'Payment completed successfully! You are now enrolled in the course.');
        }
      }

      // Otherwise redirect to courses list with success flag
      return redirect()->route('courses.index')
        ->with('enrollment_success', true)
        ->with('success_message', 'Payment completed successfully! You are now enrolled in the course.');
    } else {
      return redirect()->route('courses.index')->with('error', 'Payment verification failed. Please contact support if you believe this is an error.');
    }
  }

  /**
   * Get user's payment history
   */
  public function paymentHistory()
  {
    /** @var \App\Models\User $user */
    $user = Auth::user();
    $payments = $this->paystackService->getUserPaymentHistory($user);

    return view('payments.history', compact('payments'));
  }

  /**
   * Get available banks for transfer
   */
  public function getBanks()
  {
    $banks = $this->paystackService->getBanks();

    return response()->json([
      'status' => true,
      'banks' => $banks,
    ]);
  }

  /**
   * Resolve bank account details
   */
  public function resolveAccount(Request $request)
  {
    $request->validate([
      'account_number' => 'required|string|max:20',
      'bank_code' => 'required|string|max:10',
    ]);

    $result = $this->paystackService->resolveAccount(
      $request->account_number,
      $request->bank_code
    );

    return response()->json($result);
  }
}
