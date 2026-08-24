<?php

namespace App\Filament\Resources\LiveTrainingResource\Pages;

use App\Filament\Resources\LiveTrainingResource;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateLiveTraining extends CreateRecord
{
    protected static string $resource = LiveTrainingResource::class;

    protected function afterCreate(): void
    {
        if ($this->record->provider === 'manual') {
            return;
        }

        $result = LiveTrainingResource::generateMeeting($this->record);

        if (!$result['status']) {
            Notification::make()
                ->title('Training saved, but meeting creation failed')
                ->body(($result['message'] ?? 'Unknown error') . ' Use "Generate Meeting" to retry.')
                ->danger()
                ->send();
        }
    }
}
