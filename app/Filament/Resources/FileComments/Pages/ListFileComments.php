<?php

namespace App\Filament\Resources\FileComments\Pages;

use App\Filament\Resources\FileComments\FileCommentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFileComments extends ListRecords
{
    protected static string $resource = FileCommentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
