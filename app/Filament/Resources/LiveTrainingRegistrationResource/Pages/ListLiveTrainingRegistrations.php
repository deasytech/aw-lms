<?php

namespace App\Filament\Resources\LiveTrainingRegistrationResource\Pages;

use App\Filament\Resources\LiveTrainingRegistrationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLiveTrainingRegistrations extends ListRecords
{
    protected static string $resource = LiveTrainingRegistrationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
