<?php

namespace App\Filament\Pages;

use App\Models\GoogleCalendarToken;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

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
        return GoogleCalendarToken::query()->exists();
    }

    protected function getHeaderActions(): array
    {
        return [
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
