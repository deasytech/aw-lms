<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TwilioSmsService
{
  public static function send(string $to, string $message): bool
  {
    $accountSid = config('services.twilio.account_sid');
    $authToken = config('services.twilio.auth_token');
    $from = config('services.twilio.from');

    if (blank($accountSid) || blank($authToken) || blank($from) || blank($to)) {
      Log::warning('Twilio SMS skipped because credentials or recipient are missing', [
        'to' => $to,
        'from' => $from,
      ]);

      return false;
    }

    $recipient = preg_replace('/[^0-9+]/', '', $to);

    try {
      $response = Http::withBasicAuth($accountSid, $authToken)
        ->asForm()
        ->post('https://api.twilio.com/2010-04-01/Accounts/' . $accountSid . '/Messages.json', [
          'From' => $from,
          'To' => $recipient,
          'Body' => $message,
        ]);

      if ($response->failed()) {
        Log::error('Twilio SMS send failed', [
          'status' => $response->status(),
          'body' => $response->json(),
          'to' => $recipient,
        ]);

        return false;
      }

      Log::info('Twilio SMS sent successfully', [
        'to' => $recipient,
        'sid' => $response->json('sid') ?? null,
      ]);

      return true;
    } catch (\Throwable $e) {
      Log::error('Twilio SMS send exception', [
        'message' => $e->getMessage(),
        'to' => $recipient,
      ]);

      return false;
    }
  }
}
