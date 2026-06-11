<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CheckResendStatus extends Command
{
  protected $signature = 'resend:status';
  protected $description = 'Check Resend API key validity and account status';

  public function handle()
  {
    $this->info('🔍 Checking Resend API Status...');

    $apiKey = config('mail.mailers.resend.key');

    if (empty($apiKey)) {
      $this->error('❌ Resend API key is not configured');
      return 1;
    }

    $this->info('📧 API Key: ' . substr($apiKey, 0, 10) . '...');

    try {
      // Test the API key by trying to get account info (alternative endpoint)
      $response = Http::timeout(30)
        ->withHeaders([
          'Authorization' => 'Bearer ' . $apiKey,
          'Content-Type' => 'application/json',
        ])
        ->get('https://api.resend.com/audiences');

      $this->info('📊 Response Status: ' . $response->status());

      if ($response->successful()) {
        $this->info('✅ API key is valid and working!');
        $data = $response->json();
        $this->info('📧 Account data: ' . json_encode($data, JSON_PRETTY_PRINT));

        Log::info('Resend API key validation successful', [
          'response' => $data,
        ]);

        return 0;
      } else {
        $errorData = $response->json();
        $this->error('❌ API key validation failed');
        $this->error('📊 Status Code: ' . $response->status());
        $this->error('📧 Error: ' . json_encode($errorData, JSON_PRETTY_PRINT));

        // Common error codes
        if ($response->status() === 401) {
          $this->error('💡 This usually means your API key is invalid or expired');
        } elseif ($response->status() === 403) {
          $this->error('💡 This usually means your API key doesn\'t have the required permissions');
        }

        Log::error('Resend API key validation failed', [
          'status_code' => $response->status(),
          'error_response' => $errorData,
        ]);

        return 1;
      }
    } catch (\Exception $e) {
      $this->error('❌ Exception occurred while checking Resend API');
      $this->error('📧 Error: ' . $e->getMessage());

      // Check if it's a timeout
      if (str_contains($e->getMessage(), 'timed out')) {
        $this->error('💡 This appears to be a network timeout issue');
        $this->error('💡 Possible causes:');
        $this->error('   - Slow internet connection');
        $this->error('   - Firewall blocking outbound connections');
        $this->error('   - DNS resolution issues');
        $this->error('   - Resend API temporary issues');
      }

      Log::error('Resend API status check exception', [
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString(),
      ]);

      return 1;
    }
  }
}
