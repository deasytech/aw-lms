<?php

namespace App\Filament\Resources\CourseModuleDetailsResource\Pages;

use App\Filament\Resources\CourseModuleDetailsResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCourseModuleDetails extends ListRecords
{
  protected static string $resource = CourseModuleDetailsResource::class;

  protected function getHeaderActions(): array
  {
    return [
      Actions\CreateAction::make(),
    ];
  }
}
