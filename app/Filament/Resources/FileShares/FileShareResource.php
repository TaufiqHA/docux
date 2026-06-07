<?php

namespace App\Filament\Resources\FileShares;

use App\Filament\Resources\FileShares\Pages\CreateFileShare;
use App\Filament\Resources\FileShares\Pages\EditFileShare;
use App\Filament\Resources\FileShares\Pages\ListFileShares;
use App\Filament\Resources\FileShares\Schemas\FileShareForm;
use App\Filament\Resources\FileShares\Tables\FileSharesTable;
use App\Models\FileShare;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FileShareResource extends Resource
{
    protected static ?string $model = FileShare::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-share';

    protected static \UnitEnum|string|null $navigationGroup = 'Document Management';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return FileShareForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FileSharesTable::configure($table);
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
            'index' => ListFileShares::route('/'),
            'create' => CreateFileShare::route('/create'),
            'edit' => EditFileShare::route('/{record}/edit'),
        ];
    }
}
