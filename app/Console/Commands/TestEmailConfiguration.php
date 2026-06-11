<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\EmailService;
use Illuminate\Support\Facades\Log;

class TestEmailConfiguration extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:test {email? : The email address to send the test to}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test email configuration and send a test email using Resend API';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Testing Email Configuration...');
        
        // Get email service status
        $status = EmailService::getServiceStatus();
        
        $this->info('📧 Email Service Status:');
        $this->table(
            ['Setting', 'Value'],
            [
                ['Mailer', $status['mailer']],
                ['From Address', $status['from_address']],
                ['From Name', $status['from_name']],
                ['Resend API Key Configured', $status['resend_api_key_configured'] ? '✅ Yes' : '❌ No'],
            ]
        );
        
        if ($status['mailer'] === 'resend' && $status['resend_api_key_configured']) {
            $this->info('✅ Resend API is properly configured!');
        } else {
            $this->error('❌ Resend API is not properly configured.');
            $this->warn('Please ensure RESEND_API_KEY is set in your .env file');
            return 1;
        }
        
        // Get test email address
        $testEmail = $this->argument('email');
        if (!$testEmail) {
            $testEmail = $this->ask('Please enter an email address to send the test to');
        }
        
        if (!filter_var($testEmail, FILTER_VALIDATE_EMAIL)) {
            $this->error('❌ Invalid email address provided.');
            return 1;
        }
        
        $this->info("📤 Sending test email to: {$testEmail}");
        
        try {
            // Send test email using EmailService
            $result = EmailService::testEmailConfiguration($testEmail);
            
            if ($result['status']) {
                $this->info('✅ ' . $result['message']);
                $this->info('📧 Please check your inbox for the test email.');
                
                Log::info('Email configuration test completed successfully', [
                    'test_email' => $testEmail,
                    'mailer' => $status['mailer'],
                ]);
                
                return 0;
            } else {
                $this->error('❌ ' . $result['message']);
                
                Log::error('Email configuration test failed', [
                    'test_email' => $testEmail,
                    'error' => $result['message'],
                ]);
                
                return 1;
            }
        } catch (\Exception $e) {
            $this->error('❌ Failed to send test email: ' . $e->getMessage());
            
            Log::error('Email configuration test exception', [
                'test_email' => $testEmail,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return 1;
        }
    }
}