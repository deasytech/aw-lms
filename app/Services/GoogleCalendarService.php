<?php

namespace App\Services;

use App\Models\GoogleCalendarToken;
use App\Models\LiveTraining;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class GoogleCalendarService
{
  protected string $clientId;
  protected string $clientSecret;
  protected string $calendarId;
  protected string $baseUrl;

  public function __construct()
  {
    $this->clientId = (string) config('services.google.client_id');
    $this->clientSecret = (string) config('services.google.client_secret');
    $this->calendarId = (string) config('services.google.calendar_id', 'primary');
    $this->baseUrl = 'https://www.googleapis.com/calendar/v3';
  }

  public function isConnected(): bool
  {
    // Refreshes an expired access token; a revoked refresh token is removed,
    // so this only returns true while the connection actually works.
    return $this->getValidAccessToken() !== null;
  }

  /**
   * Get a valid access token, refreshing it if expired.
   */
  protected function getValidAccessToken(): ?string
  {
    $token = GoogleCalendarToken::query()->first();

    if (!$token) {
      return null;
    }

    if (!$token->isExpired()) {
      return $token->access_token;
    }

    try {
      /** @var Response $response */
      $response = Http::asForm()
        ->timeout(15)
        ->post('https://oauth2.googleapis.com/token', [
          'client_id' => $this->clientId,
          'client_secret' => $this->clientSecret,
          'refresh_token' => $token->refresh_token,
          'grant_type' => 'refresh_token',
        ]);

      if ($response->successful()) {
        $data = $response->json();

        $token->update([
          'access_token' => $data['access_token'],
          'expires_at' => now()->addSeconds($data['expires_in'] ?? 3600),
        ]);

        return $token->access_token;
      }

      Log::error('Google token refresh failed', [
        'response' => $response->json(),
      ]);

      // The refresh token was revoked or expired; drop it so the admin is
      // prompted to reconnect instead of seeing a stale "Connected" status.
      if ($response->json('error') === 'invalid_grant') {
        $token->delete();
      }

      return null;
    } catch (\Exception $e) {
      Log::error('Google token refresh error', [
        'error' => $e->getMessage(),
      ]);

      return null;
    }
  }

  /**
   * Create a Calendar event with Google Meet conferencing for a Live Training.
   */
  public function createEvent(LiveTraining $training): array
  {
    $token = $this->getValidAccessToken();

    if (!$token) {
      return [
        'status' => false,
        'message' => 'Google Calendar is not connected or its access expired. Reconnect it from the Integrations page.',
      ];
    }

    try {
      /** @var Response $response */
      $response = Http::withToken($token)
        ->acceptJson()
        ->timeout(30)
        ->post("{$this->baseUrl}/calendars/{$this->calendarId}/events?conferenceDataVersion=1", [
          'summary' => $training->title,
          'description' => (string) $training->description,
          'start' => [
            'dateTime' => $training->start_time?->toAtomString(),
            'timeZone' => 'UTC',
          ],
          'end' => [
            'dateTime' => ($training->end_time ?? $training->start_time?->copy()->addMinutes($training->duration ?: 60))?->toAtomString(),
            'timeZone' => 'UTC',
          ],
          'conferenceData' => [
            'createRequest' => [
              'requestId' => (string) Str::uuid(),
              'conferenceSolutionKey' => [
                'type' => 'hangoutsMeet',
              ],
            ],
          ],
        ]);

      if ($response->successful()) {
        $data = $response->json();

        return [
          'status' => true,
          'meeting_link' => $data['hangoutLink'] ?? null,
          'meeting_id' => $data['conferenceData']['conferenceId'] ?? null,
          'meeting_password' => null,
          'provider_event_id' => $data['id'] ?? null,
        ];
      }

      Log::error('Google Calendar event creation failed', [
        'response' => $response->json(),
        'training_id' => $training->id,
      ]);

      return [
        'status' => false,
        'message' => $response->json('error.message') ?? 'Google Meet event creation failed',
      ];
    } catch (\Exception $e) {
      Log::error('Google Calendar event creation error', [
        'error' => $e->getMessage(),
        'training_id' => $training->id,
      ]);

      return [
        'status' => false,
        'message' => 'Google Meet event creation error',
      ];
    }
  }

  /**
   * Update an existing Calendar event.
   */
  public function updateEvent(LiveTraining $training): array
  {
    $token = $this->getValidAccessToken();

    if (!$token) {
      return [
        'status' => false,
        'message' => 'Google Calendar is not connected or its access expired. Reconnect it from the Integrations page.',
      ];
    }

    if (!$training->provider_event_id) {
      return [
        'status' => false,
        'message' => 'No Google Calendar event to update',
      ];
    }

    try {
      /** @var Response $response */
      $response = Http::withToken($token)
        ->acceptJson()
        ->timeout(30)
        ->patch("{$this->baseUrl}/calendars/{$this->calendarId}/events/{$training->provider_event_id}", [
          'summary' => $training->title,
          'description' => (string) $training->description,
          'start' => [
            'dateTime' => $training->start_time?->toAtomString(),
            'timeZone' => 'UTC',
          ],
          'end' => [
            'dateTime' => ($training->end_time ?? $training->start_time?->copy()->addMinutes($training->duration ?: 60))?->toAtomString(),
            'timeZone' => 'UTC',
          ],
        ]);

      if ($response->successful()) {
        return [
          'status' => true,
          'meeting_link' => $training->meeting_link,
          'meeting_id' => $training->meeting_id,
          'meeting_password' => null,
          'provider_event_id' => $training->provider_event_id,
        ];
      }

      Log::error('Google Calendar event update failed', [
        'response' => $response->json(),
        'training_id' => $training->id,
      ]);

      return [
        'status' => false,
        'message' => $response->json('error.message') ?? 'Google Meet event update failed',
      ];
    } catch (\Exception $e) {
      Log::error('Google Calendar event update error', [
        'error' => $e->getMessage(),
        'training_id' => $training->id,
      ]);

      return [
        'status' => false,
        'message' => 'Google Meet event update error',
      ];
    }
  }

  /**
   * Delete a Calendar event.
   */
  public function deleteEvent(LiveTraining $training): array
  {
    $token = $this->getValidAccessToken();

    if (!$token) {
      return [
        'status' => false,
        'message' => 'Google Calendar is not connected or its access expired. Reconnect it from the Integrations page.',
      ];
    }

    if (!$training->provider_event_id) {
      return ['status' => true];
    }

    try {
      /** @var Response $response */
      $response = Http::withToken($token)
        ->acceptJson()
        ->timeout(30)
        ->delete("{$this->baseUrl}/calendars/{$this->calendarId}/events/{$training->provider_event_id}");

      if ($response->successful() || $response->status() === 410 || $response->status() === 404) {
        return ['status' => true];
      }

      Log::error('Google Calendar event deletion failed', [
        'response' => $response->json(),
        'training_id' => $training->id,
      ]);

      return [
        'status' => false,
        'message' => $response->json('error.message') ?? 'Google Meet event deletion failed',
      ];
    } catch (\Exception $e) {
      Log::error('Google Calendar event deletion error', [
        'error' => $e->getMessage(),
        'training_id' => $training->id,
      ]);

      return [
        'status' => false,
        'message' => 'Google Meet event deletion error',
      ];
    }
  }
}
