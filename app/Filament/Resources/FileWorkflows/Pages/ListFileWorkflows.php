<?php

namespace App\Filament\Resources\FileWorkflows\Pages;

use App\Filament\Resources\FileWorkflows\FileWorkflowResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFileWorkflows extends ListRecords
{
    protected static string $resource = FileWorkflowResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
