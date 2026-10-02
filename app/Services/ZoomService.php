<?php

namespace App\Services;

use App\Models\LiveTraining;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ZoomService
{
  protected string $accountId;
  protected string $clientId;
  protected string $clientSecret;
  protected string $hostUserId;
  protected string $baseUrl;

  public function __construct()
  {
    $this->accountId = (string) config('services.zoom.account_id');
    $this->clientId = (string) config('services.zoom.client_id');
    $this->clientSecret = (string) config('services.zoom.client_secret');
    $this->hostUserId = (string) config('services.zoom.host_user_id', 'me');
    $this->baseUrl = 'https://api.zoom.us/v2';
  }

  /**
   * Get a cached Server-to-Server OAuth access token.
   */
  protected function getAccessToken(): ?string
  {
    return Cache::remember('zoom_access_token', 3300, function () {
      try {
        /** @var Response $response */
        $response = Http::asForm()
          ->withBasicAuth($this->clientId, $this->clientSecret)
          ->timeout(15)
          ->post('https://zoom.us/oauth/token', [
            'grant_type' => 'account_credentials',
            'account_id' => $this->accountId,
          ]);

        if ($response->successful()) {
          return $response->json('access_token');
        }

        Log::error('Zoom token request failed', [
          'response' => $response->json(),
        ]);

        return null;
      } catch (\Exception $e) {
        Log::error('Zoom token request error', [
          'error' => $e->getMessage(),
        ]);

        return null;
      }
    });
  }

  /**
   * Verify the credentials by requesting a fresh token and looking up the host user.
   */
  public function testConnection(): array
  {
    Cache::forget('zoom_access_token');

    try {
      /** @var Response $tokenResponse */
      $tokenResponse = Http::asForm()
        ->withBasicAuth($this->clientId, $this->clientSecret)
        ->timeout(15)
        ->post('https://zoom.us/oauth/token', [
          'grant_type' => 'account_credentials',
          'account_id' => $this->accountId,
        ]);

      if (!$tokenResponse->successful()) {
        return [
          'status' => false,
          'message' => 'Authentication failed: ' . ($tokenResponse->json('reason') ?? $tokenResponse->json('message') ?? 'check the Account ID, Client ID and Client Secret, and that the app is activated.'),
        ];
      }

      Cache::put('zoom_access_token', $tokenResponse->json('access_token'), 3300);

      /** @var Response $userResponse */
      $userResponse = Http::withToken($tokenResponse->json('access_token'))
        ->acceptJson()
        ->timeout(15)
        ->get("{$this->baseUrl}/users/{$this->hostUserId}");

      if (!$userResponse->successful()) {
        // Meeting creation only needs meeting scopes, so a missing user scope is not fatal.
        if (str_contains((string) $userResponse->json('message'), 'scopes')) {
          return [
            'status' => true,
            'message' => 'Credentials are valid. The host user could not be verified because the Zoom app lacks the user:read scope (optional).',
          ];
        }

        return [
          'status' => false,
          'message' => 'Authenticated, but the host user could not be read: ' . ($userResponse->json('message') ?? 'check the host user and app scopes.'),
        ];
      }

      return [
        'status' => true,
        'message' => 'Connected as ' . ($userResponse->json('email') ?? $this->hostUserId) . '.',
      ];
    } catch (\Exception $e) {
      Log::error('Zoom connection test error', ['error' => $e->getMessage()]);

      return [
        'status' => false,
        'message' => 'Could not reach Zoom: ' . $e->getMessage(),
      ];
    }
  }

  /**
   * Create a Zoom meeting for a Live Training.
   */
  public function createMeeting(LiveTraining $training): array
  {
    $token = $this->getAccessToken();

    if (!$token) {
      return [
        'status' => false,
        'message' => 'Unable to authenticate with Zoom',
      ];
    }

    try {
      /** @var Response $response */
      $response = Http::withToken($token)
        ->acceptJson()
        ->timeout(30)
        ->post("{$this->baseUrl}/users/{$this->hostUserId}/meetings", [
          'topic' => $training->title,
          'agenda' => (string) $training->description,
          'type' => 2, // scheduled meeting
          'start_time' => $training->start_time?->utc()->format('Y-m-d\TH:i:s\Z'),
          'duration' => $training->duration ?: 60,
          'timezone' => 'UTC',
          'settings' => [
            'join_before_host' => false,
            'waiting_room' => true,
            'approval_type' => 2,
          ],
        ]);

      if ($response->successful()) {
        $data = $response->json();

        return [
          'status' => true,
          'meeting_link' => $data['join_url'] ?? null,
          'meeting_id' => isset($data['id']) ? (string) $data['id'] : null,
          'meeting_password' => $data['password'] ?? null,
          'provider_event_id' => isset($data['id']) ? (string) $data['id'] : null,
        ];
      }

      Log::error('Zoom meeting creation failed', [
        'response' => $response->json(),
        'training_id' => $training->id,
      ]);

      return [
        'status' => false,
        'message' => $response->json('message') ?? 'Zoom meeting creation failed',
      ];
    } catch (\Exception $e) {
      Log::error('Zoom meeting creation error', [
        'error' => $e->getMessage(),
        'training_id' => $training->id,
      ]);

      return [
        'status' => false,
        'message' => 'Zoom meeting creation error',
      ];
    }
  }

  /**
   * Update an existing Zoom meeting.
   */
  public function updateMeeting(LiveTraining $training): array
  {
    $token = $this->getAccessToken();

    if (!$token) {
      return [
        'status' => false,
        'message' => 'Unable to authenticate with Zoom',
      ];
    }

    if (!$training->meeting_id) {
      return [
        'status' => false,
        'message' => 'No Zoom meeting to update',
      ];
    }

    try {
      /** @var Response $response */
      $response = Http::withToken($token)
        ->acceptJson()
        ->timeout(30)
        ->patch("{$this->baseUrl}/meetings/{$training->meeting_id}", [
          'topic' => $training->title,
          'agenda' => (string) $training->description,
          'start_time' => $training->start_time?->utc()->format('Y-m-d\TH:i:s\Z'),
          'duration' => $training->duration ?: 60,
          'timezone' => 'UTC',
        ]);

      if ($response->successful() || $response->status() === 204) {
        return [
          'status' => true,
          'meeting_link' => $training->meeting_link,
          'meeting_id' => $training->meeting_id,
          'meeting_password' => $training->meeting_password,
          'provider_event_id' => $training->meeting_id,
        ];
      }

      Log::error('Zoom meeting update failed', [
        'response' => $response->json(),
        'training_id' => $training->id,
      ]);

      return [
        'status' => false,
        'message' => $response->json('message') ?? 'Zoom meeting update failed',
      ];
    } catch (\Exception $e) {
      Log::error('Zoom meeting update error', [
        'error' => $e->getMessage(),
        'training_id' => $training->id,
      ]);

      return [
        'status' => false,
        'message' => 'Zoom meeting update error',
      ];
    }
  }

  /**
   * Delete a Zoom meeting.
   */
  public function deleteMeeting(LiveTraining $training): array
  {
    $token = $this->getAccessToken();

    if (!$token) {
      return [
        'status' => false,
        'message' => 'Unable to authenticate with Zoom',
      ];
    }

    if (!$training->meeting_id) {
      return [
        'status' => true,
      ];
    }

    try {
      /** @var Response $response */
      $response = Http::withToken($token)
        ->acceptJson()
        ->timeout(30)
        ->delete("{$this->baseUrl}/meetings/{$training->meeting_id}");

      if ($response->successful() || $response->status() === 204 || $response->status() === 404) {
        return ['status' => true];
      }

      Log::error('Zoom meeting deletion failed', [
        'response' => $response->json(),
        'training_id' => $training->id,
      ]);

      return [
        'status' => false,
        'message' => $response->json('message') ?? 'Zoom meeting deletion failed',
      ];
    } catch (\Exception $e) {
      Log::error('Zoom meeting deletion error', [
        'error' => $e->getMessage(),
        'training_id' => $training->id,
      ]);

      return [
        'status' => false,
        'message' => 'Zoom meeting deletion error',
      ];
    }
  }
}
