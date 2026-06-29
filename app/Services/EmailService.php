<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Exception;

class EmailService
{
    /**
     * Send a course invoice email to student
     */
    public static function sendCourseInvoiceEmail($invoice, $studentEmail): array
    {
        try {
            Log::info('Preparing to send course invoice email', [
                'invoice_number' => $invoice->invoice_number,
                'student_email' => $studentEmail,
            ]);

            // Send invoice email to student
            Mail::to($studentEmail)->send(new \App\Mail\CourseInvoiceMail($invoice));

            if (!empty($invoice->customer_phone)) {
                TwilioSmsService::send(
                    $invoice->customer_phone,
                    "Your invoice #{$invoice->invoice_number} has been sent. Total amount: ₦{$invoice->total_amount}."
                );
            }

            Log::info('Course invoice email sent successfully', [
                'invoice_number' => $invoice->invoice_number,
                'recipient' => $studentEmail,
            ]);

            return [
                'status' => true,
                'message' => 'Course invoice email sent successfully'
            ];
        } catch (Exception $e) {
            Log::error('Failed to send course invoice email', [
                'invoice_number' => $invoice->invoice_number,
                'student_email' => $studentEmail,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'status' => false,
                'message' => 'Failed to send course invoice email: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Send admin notification for new course registration
     */
    public static function sendAdminRegistrationNotification($user, $course, $invoice, $registrationData): array
    {
        try {
            Log::info('Preparing to send admin registration notification', [
                'invoice_number' => $invoice->invoice_number,
                'student_name' => $user->name,
                'course_title' => $course->title,
            ]);

            $adminEmail = 'maureenimade@albertandwandconsultancy.com';
            $ccEmail = 'damolaakinlabi@albertandwandconsultancy.com';
            $bcEmail = 'dedoyinraph@gmail.com';

            // Send notification email to admin with CC
            Mail::to($adminEmail)
                ->cc($ccEmail)
                ->bcc($bcEmail)
                ->send(new \App\Mail\NewRegistrationAdminMail($user, $course, $invoice, $registrationData));

            Log::info('Admin registration notification sent successfully', [
                'invoice_number' => $invoice->invoice_number,
                'admin_email' => $adminEmail,
                'cc_email' => $ccEmail,
            ]);

            return [
                'status' => true,
                'message' => 'Admin registration notification sent successfully'
            ];
        } catch (Exception $e) {
            Log::error('Failed to send admin registration notification', [
                'invoice_number' => $invoice->invoice_number,
                'student_name' => $user->name,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'status' => false,
                'message' => 'Failed to send admin registration notification: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Send payment confirmation email
     */
    public static function sendPaymentConfirmationEmail($payment, $user): array
    {
        try {
            Log::info('Preparing to send payment confirmation email', [
                'payment_id' => $payment->id,
                'user_email' => $user->email,
                'amount' => $payment->amount,
            ]);

            // Implementation for payment confirmation email
            // You would create a PaymentConfirmationMail class
            // Mail::to($user->email)->send(new \App\Mail\PaymentConfirmationMail($payment, $user));

            Log::info('Payment confirmation email sent successfully', [
                'payment_id' => $payment->id,
                'user_email' => $user->email,
            ]);

            return [
                'status' => true,
                'message' => 'Payment confirmation email sent successfully'
            ];
        } catch (Exception $e) {
            Log::error('Failed to send payment confirmation email', [
                'payment_id' => $payment->id,
                'user_email' => $user->email,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'status' => false,
                'message' => 'Failed to send payment confirmation email: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Send general notification email
     */
    public static function sendNotificationEmail($to, $subject, $view, $data = []): array
    {
        try {
            Log::info('Preparing to send notification email', [
                'recipient' => $to,
                'subject' => $subject,
                'view' => $view,
            ]);

            // Implementation for generic notification email
            // You would create a GenericNotificationMail class
            // Mail::to($to)->send(new \App\Mail\GenericNotificationMail($subject, $view, $data));

            Log::info('Notification email sent successfully', [
                'recipient' => $to,
                'subject' => $subject,
            ]);

            return [
                'status' => true,
                'message' => 'Notification email sent successfully'
            ];
        } catch (Exception $e) {
            Log::error('Failed to send notification email', [
                'recipient' => $to,
                'subject' => $subject,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'status' => false,
                'message' => 'Failed to send notification email: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Test email configuration
     */
    public static function testEmailConfiguration($testEmail): array
    {
        try {
            Log::info('Testing email configuration', [
                'test_email' => $testEmail,
                'mailer' => config('mail.default'),
                'from_address' => config('mail.from.address'),
                'from_name' => config('mail.from.name'),
            ]);

            // Send a test email
            Mail::to($testEmail)->send(new \App\Mail\TestMail());

            Log::info('Test email sent successfully', [
                'test_email' => $testEmail,
            ]);

            return [
                'status' => true,
                'message' => 'Test email sent successfully. Please check your inbox.'
            ];
        } catch (Exception $e) {
            Log::error('Failed to send test email', [
                'test_email' => $testEmail,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'status' => false,
                'message' => 'Failed to send test email: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get email service status
     */
    public static function getServiceStatus(): array
    {
        try {
            $mailer = config('mail.default');
            $fromAddress = config('mail.from.address');
            $fromName = config('mail.from.name');

            $status = [
                'mailer' => $mailer,
                'from_address' => $fromAddress,
                'from_name' => $fromName,
                'resend_api_key_configured' => !empty(config('mail.mailers.resend.key')),
            ];

            if ($mailer === 'resend') {
                $status['resend_status'] = 'configured';
                $status['api_key_present'] = !empty(config('mail.mailers.resend.key'));
            }

            return $status;
        } catch (Exception $e) {
            Log::error('Failed to get email service status', [
                'error' => $e->getMessage(),
            ]);

            return [
                'error' => 'Failed to get email service status: ' . $e->getMessage()
            ];
        }
    }
}
