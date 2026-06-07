<?php

namespace App\Filament\Resources\FileShares\Pages;

use App\Filament\Resources\FileShares\FileShareResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFileShares extends ListRecords
{
    protected static string $resource = FileShareResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
