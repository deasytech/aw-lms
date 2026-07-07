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
    $maskedTo = self::maskPhone($to);
    $maskedFrom = self::maskPhone($from);

    if (blank($accountSid) || blank($authToken) || blank($from) || blank($to)) {
      Log::warning('Twilio SMS skipped because credentials or recipient are missing', [
        'to' => $maskedTo,
        'from' => $maskedFrom,
        'status' => 'missing_credentials',
      ]);

      return false;
    }

    $recipient = preg_replace('/[^0-9+]/', '', $to);
    $maskedRecipient = self::maskPhone($recipient);

    if (! preg_match('/^\+[1-9]\d{1,14}$/', $recipient)) {
      Log::warning('Twilio SMS skipped because recipient is invalid after sanitization', [
        'to' => $maskedTo,
        'from' => $maskedFrom,
        'status' => 'invalid_recipient',
      ]);

      return false;
    }

    try {
      $response = Http::withBasicAuth($accountSid, $authToken)
        ->connectTimeout(5)
        ->timeout(10)
        ->asForm()
        ->post('https://api.twilio.com/2010-04-01/Accounts/' . $accountSid . '/Messages.json', [
          'From' => $from,
          'To' => $recipient,
          'Body' => $message,
        ]);

      if ($response->failed()) {
        Log::error('Twilio SMS send failed', [
          'to' => $maskedRecipient,
          'from' => $maskedFrom,
          'status' => $response->status(),
          'error_code' => $response->json('code') ?? null,
          'error' => self::shortMessage((string) ($response->json('message') ?? $response->reason() ?? 'send_failed')),
        ]);

        return false;
      }

      Log::info('Twilio SMS sent successfully', [
        'to' => $maskedRecipient,
        'sid' => $response->json('sid') ?? null,
      ]);

      return true;
    } catch (\Throwable $e) {
      Log::error('Twilio SMS send exception', [
        'to' => $maskedRecipient,
        'from' => $maskedFrom,
        'error_code' => 'exception',
        'error' => self::shortMessage($e->getMessage()),
      ]);

      return false;
    }
  }

  private static function maskPhone(?string $phone): string
  {
    if (blank($phone)) {
      return '***';
    }

    $value = preg_replace('/\s+/', '', (string) $phone);
    $length = strlen($value);

    if ($length <= 4) {
      return str_repeat('*', $length);
    }

    return str_repeat('*', $length - 4) . substr($value, -4);
  }

  private static function shortMessage(string $message): string
  {
    $normalized = trim(preg_replace('/\s+/', ' ', $message));

    if ($normalized === '') {
      return 'unknown_error';
    }

    return substr($normalized, 0, 120);
  }
}
