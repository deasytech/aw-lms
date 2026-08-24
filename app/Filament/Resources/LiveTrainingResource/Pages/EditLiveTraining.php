<?php

namespace App\Filament\Resources\LiveTrainingResource\Pages;

use App\Filament\Resources\LiveTrainingResource;
use App\Models\LiveTraining;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditLiveTraining extends EditRecord
{
    protected static string $resource = LiveTrainingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('generateMeeting')
                ->label(fn (LiveTraining $record) => $record->provider_event_id || $record->meeting_id ? 'Regenerate Meeting' : 'Generate Meeting')
                ->icon('heroicon-o-video-camera')
                ->visible(fn (LiveTraining $record) => in_array($record->provider, ['zoom', 'google_meet']))
                ->requiresConfirmation()
                ->action(function () {
                    $result = LiveTrainingResource::generateMeeting($this->record);

                    $result['status']
                        ? Notification::make()->title('Meeting generated successfully')->success()->send()
                        : Notification::make()->title('Meeting generation failed')->body($result['message'] ?? 'Unknown error')->danger()->send();

                    $this->fillForm();
                }),
            Actions\DeleteAction::make(),
        ];
    }
}
