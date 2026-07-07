<?php

namespace App\Filament\Resources\LessonResource\Pages;

use App\Filament\Resources\LessonResource;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use League\Flysystem\UnableToRetrieveMetadata;

class EditLesson extends EditRecord
{
    protected static string $resource = LessonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    public function save(bool $shouldRedirect = true, bool $shouldSendSavedNotification = true): void
    {
        try {
            parent::save($shouldRedirect, $shouldSendSavedNotification);
        } catch (UnableToRetrieveMetadata $e) {
            Notification::make()
                ->title('File Upload Error')
                ->body('The uploaded file could not be processed on the server. Please try uploading it again.')
                ->danger()
                ->persistent()
                ->send();
        }
    }
}
