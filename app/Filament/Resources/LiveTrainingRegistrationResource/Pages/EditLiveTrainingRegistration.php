<?php

namespace App\Filament\Resources\LiveTrainingRegistrationResource\Pages;

use App\Filament\Resources\LiveTrainingRegistrationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLiveTrainingRegistration extends EditRecord
{
    protected static string $resource = LiveTrainingRegistrationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
