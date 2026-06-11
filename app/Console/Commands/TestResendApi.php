<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TestResendApi extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'resend:test-api {email? : The email address to send the test to}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test Resend API directly to check delivery status';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Testing Resend API Directly...');

        $apiKey = config('mail.mailers.resend.key');
        $fromEmail = config('mail.from.address');
        $fromName = config('mail.from.name');

        if (empty($apiKey)) {
            $this->error('❌ Resend API key is not configured');
            return 1;
        }

        $this->info('📧 API Key: ' . substr($apiKey, 0, 10) . '...');
        $this->info('📧 From: ' . $fromName . ' <' . $fromEmail . '>');

        $testEmail = $this->argument('email') ?? $this->ask('Please enter an email address to send the test to');

        if (!filter_var($testEmail, FILTER_VALIDATE_EMAIL)) {
            $this->error('❌ Invalid email address provided');
            return 1;
        }

        $this->info("📤 Sending test email to: {$testEmail}");

        try {
            // Test the Resend API directly with extended timeout
            $response = Http::timeout(60)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type' => 'application/json',
                ])->post('https://api.resend.com/emails', [
                    'from' => $fromName . ' <' . $fromEmail . '>',
                    'to' => [$testEmail],
                    'subject' => 'Direct Resend API Test - ' . now()->format('Y-m-d H:i:s'),
                    'html' => '<h1>🎉 Direct Resend API Test</h1>
                          <p>This is a direct test of the Resend API to check delivery status.</p>
                          <p><strong>Timestamp:</strong> ' . now()->format('Y-m-d H:i:s') . '</p>
                          <p><strong>From:</strong> ' . $fromEmail . '</p>
                          <p><strong>To:</strong> ' . $testEmail . '</p>
                          <p>If you receive this email, the Resend API is working correctly!</p>',
                    'text' => 'Direct Resend API Test - This is a direct test of the Resend API to check delivery status. Timestamp: ' . now()->format('Y-m-d H:i:s'),
                ]);

            $this->info('📊 Response Status: ' . $response->status());

            if ($response->successful()) {
                $data = $response->json();
                $this->info('✅ Email sent successfully via Resend API!');
                $this->info('📧 Email ID: ' . ($data['id'] ?? 'N/A'));
                $this->info('📧 Response: ' . json_encode($data, JSON_PRETTY_PRINT));

                Log::info('Direct Resend API test successful', [
                    'email' => $testEmail,
                    'response' => $data,
                    'email_id' => $data['id'] ?? null,
                ]);

                // Check if we got an email ID for tracking
                if (isset($data['id'])) {
                    $this->info('💡 You can track this email in your Resend dashboard using ID: ' . $data['id']);
                }

                return 0;
            } else {
                $errorData = $response->json();
                $this->error('❌ Failed to send email via Resend API');
                $this->error('📊 Status Code: ' . $response->status());
                $this->error('📧 Error Response: ' . json_encode($errorData, JSON_PRETTY_PRINT));

                Log::error('Direct Resend API test failed', [
                    'email' => $testEmail,
                    'status_code' => $response->status(),
                    'error_response' => $errorData,
                ]);

                return 1;
            }
        } catch (\Exception $e) {
            $this->error('❌ Exception occurred while testing Resend API');
            $this->error('📧 Error: ' . $e->getMessage());

            Log::error('Direct Resend API test exception', [
                'email' => $testEmail,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return 1;
        }
    }
}
