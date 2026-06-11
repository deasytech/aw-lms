<?php

namespace App\Filament\Resources\LiveTrainingResource\Pages;

use App\Filament\Resources\LiveTrainingResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLiveTraining extends EditRecord
{
    protected static string $resource = LiveTrainingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
