<?php

namespace App\Filament\Resources\CourseModuleDetailsResource\Pages;

use App\Filament\Resources\CourseModuleDetailsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCourseModuleDetails extends EditRecord
{
  protected static string $resource = CourseModuleDetailsResource::class;

  protected function getHeaderActions(): array
  {
    return [
      Actions\DeleteAction::make(),
    ];
  }
}
