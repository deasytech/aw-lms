<?php

namespace App\Filament\Resources\LiveTrainingResource\Pages;

use App\Filament\Resources\LiveTrainingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLiveTrainings extends ListRecords
{
    protected static string $resource = LiveTrainingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
