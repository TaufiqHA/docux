<?php

namespace App\Filament\Resources\FileComments;

use App\Filament\Resources\FileComments\Pages\CreateFileComment;
use App\Filament\Resources\FileComments\Pages\EditFileComment;
use App\Filament\Resources\FileComments\Pages\ListFileComments;
use App\Filament\Resources\FileComments\Schemas\FileCommentForm;
use App\Filament\Resources\FileComments\Tables\FileCommentsTable;
use App\Models\FileComment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FileCommentResource extends Resource
{
    protected static ?string $model = FileComment::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chat-bubble-left-ellipsis';

    protected static \UnitEnum|string|null $navigationGroup = 'Document Management';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return FileCommentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FileCommentsTable::configure($table);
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
            'index' => ListFileComments::route('/'),
            'create' => CreateFileComment::route('/create'),
            'edit' => EditFileComment::route('/{record}/edit'),
        ];
    }
}
