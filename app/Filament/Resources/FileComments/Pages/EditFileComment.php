<?php

namespace App\Filament\Resources\FileComments\Pages;

use App\Filament\Resources\FileComments\FileCommentResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFileComment extends EditRecord
{
    protected static string $resource = FileCommentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
