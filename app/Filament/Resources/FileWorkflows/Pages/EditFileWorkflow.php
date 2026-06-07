<?php

namespace App\Filament\Resources\FileWorkflows\Pages;

use App\Filament\Resources\FileWorkflows\FileWorkflowResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFileWorkflow extends EditRecord
{
    protected static string $resource = FileWorkflowResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
