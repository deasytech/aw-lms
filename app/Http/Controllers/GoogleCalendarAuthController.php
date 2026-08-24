<?php

namespace App\Http\Controllers;

use App\Models\GoogleCalendarToken;
use Illuminate\Http\Client\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoogleCalendarAuthController extends Controller
{
  /**
   * Redirect the admin to Google's OAuth consent screen.
   */
  public function redirect()
  {
    $query = http_build_query([
      'client_id' => config('services.google.client_id'),
      'redirect_uri' => config('services.google.redirect_uri'),
      'response_type' => 'code',
      'scope' => 'https://www.googleapis.com/auth/calendar.events',
      'access_type' => 'offline',
      'prompt' => 'consent',
    ]);

    return redirect()->away("https://accounts.google.com/o/oauth2/v2/auth?{$query}");
  }

  /**
   * Handle Google's OAuth callback and store the refresh token.
   */
  public function callback(Request $request)
  {
    $code = $request->query('code');

    if (!$code) {
      return redirect()->route('filament.admin.pages.integrations')
        ->with('error', 'Google authorization was cancelled or failed.');
    }

    try {
      /** @var Response $response */
      $response = Http::asForm()
        ->timeout(15)
        ->post('https://oauth2.googleapis.com/token', [
          'code' => $code,
          'client_id' => config('services.google.client_id'),
          'client_secret' => config('services.google.client_secret'),
          'redirect_uri' => config('services.google.redirect_uri'),
          'grant_type' => 'authorization_code',
        ]);

      if (!$response->successful()) {
        Log::error('Google Calendar token exchange failed', [
          'response' => $response->json(),
        ]);

        return redirect()->route('filament.admin.pages.integrations')
          ->with('error', 'Failed to connect Google Calendar.');
      }

      $data = $response->json();

      if (empty($data['refresh_token'])) {
        return redirect()->route('filament.admin.pages.integrations')
          ->with('error', 'Google did not return a refresh token. Disconnect any previous access at myaccount.google.com/permissions and try again.');
      }

      GoogleCalendarToken::query()->delete();

      GoogleCalendarToken::create([
        'access_token' => $data['access_token'],
        'refresh_token' => $data['refresh_token'],
        'expires_at' => now()->addSeconds($data['expires_in'] ?? 3600),
        'scope' => $data['scope'] ?? null,
      ]);

      return redirect()->route('filament.admin.pages.integrations')
        ->with('success', 'Google Calendar connected successfully.');
    } catch (\Exception $e) {
      Log::error('Google Calendar token exchange error', [
        'error' => $e->getMessage(),
      ]);

      return redirect()->route('filament.admin.pages.integrations')
        ->with('error', 'Failed to connect Google Calendar.');
    }
  }
}
