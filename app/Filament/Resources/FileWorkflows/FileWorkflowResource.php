<?php

namespace App\Filament\Resources\FileWorkflows;

use App\Filament\Resources\FileWorkflows\Pages\CreateFileWorkflow;
use App\Filament\Resources\FileWorkflows\Pages\EditFileWorkflow;
use App\Filament\Resources\FileWorkflows\Pages\ListFileWorkflows;
use App\Filament\Resources\FileWorkflows\Schemas\FileWorkflowForm;
use App\Filament\Resources\FileWorkflows\Tables\FileWorkflowsTable;
use App\Models\FileWorkflow;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FileWorkflowResource extends Resource
{
    protected static ?string $model = FileWorkflow::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static \UnitEnum|string|null $navigationGroup = 'Document Management';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return FileWorkflowForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FileWorkflowsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFileWorkflows::route('/'),
            'create' => CreateFileWorkflow::route('/create'),
            'edit' => EditFileWorkflow::route('/{record}/edit'),
        ];
    }
}
