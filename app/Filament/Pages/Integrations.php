<?php

namespace App\Filament\Pages;

use App\Models\GoogleCalendarToken;
use App\Models\IntegrationSetting;
use App\Services\GoogleCalendarService;
use App\Services\ZoomService;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Cache;

class Integrations extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-puzzle-piece';

    protected static ?string $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'Integrations';

    protected static string $view = 'filament.pages.integrations';

    public function mount(): void
    {
        if (session()->has('success')) {
            Notification::make()
                ->title(session('success'))
                ->success()
                ->send();
        }

        if (session()->has('error')) {
            Notification::make()
                ->title(session('error'))
                ->danger()
                ->send();
        }
    }

    public function getZoomConnected(): bool
    {
        return filled(config('services.zoom.account_id'))
            && filled(config('services.zoom.client_id'))
            && filled(config('services.zoom.client_secret'));
    }

    public function getGoogleConnected(): bool
    {
        return app(GoogleCalendarService::class)->isConnected();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('configureZoom')
                ->label('Configure Zoom')
                ->icon('heroicon-o-video-camera')
                ->modalHeading('Zoom credentials')
                ->modalDescription('Server-to-Server OAuth app credentials from the Zoom account that will host the meetings. Leave a field blank to keep its current value.')
                ->form([
                    TextInput::make('account_id')
                        ->label('Account ID')
                        ->required(!filled(config('services.zoom.account_id'))),
                    TextInput::make('client_id')
                        ->label('Client ID')
                        ->required(!filled(config('services.zoom.client_id'))),
                    TextInput::make('client_secret')
                        ->label('Client Secret')
                        ->password()
                        ->revealable()
                        ->required(!filled(config('services.zoom.client_secret'))),
                    TextInput::make('host_user_id')
                        ->label('Host user (email or user ID)')
                        ->default(config('services.zoom.host_user_id', 'me'))
                        ->helperText('Use "me" for the account owner.')
                        ->required(),
                ])
                ->action(function (array $data) {
                    foreach ($data as $field => $value) {
                        if (filled($value)) {
                            IntegrationSetting::updateOrCreate(
                                ['key' => "services.zoom.{$field}"],
                                ['value' => $value],
                            );
                        }
                    }

                    // Drop the cached token so the new account is used immediately.
                    Cache::forget('zoom_access_token');

                    Notification::make()
                        ->title('Zoom credentials saved')
                        ->success()
                        ->send();
                }),

            Action::make('testZoom')
                ->label('Test Zoom connection')
                ->icon('heroicon-o-signal')
                ->color('gray')
                ->visible(fn () => $this->getZoomConnected())
                ->action(function () {
                    $result = app(ZoomService::class)->testConnection();

                    Notification::make()
                        ->title($result['status'] ? 'Zoom connection successful' : 'Zoom connection failed')
                        ->body($result['message'])
                        ->color($result['status'] ? 'success' : 'danger')
                        ->icon($result['status'] ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle')
                        ->persistent(!$result['status'])
                        ->send();
                }),

            Action::make('connectGoogle')
                ->label('Connect Google Calendar')
                ->icon('heroicon-o-link')
                ->url(route('google-calendar.connect'))
                ->visible(fn () => !$this->getGoogleConnected()),

            Action::make('disconnectGoogle')
                ->label('Disconnect Google Calendar')
                ->icon('heroicon-o-link-slash')
                ->color('danger')
                ->requiresConfirmation()
                ->visible(fn () => $this->getGoogleConnected())
                ->action(function () {
                    GoogleCalendarToken::query()->delete();

                    Notification::make()
                        ->title('Google Calendar disconnected')
                        ->success()
                        ->send();
                }),
        ];
    }
}
