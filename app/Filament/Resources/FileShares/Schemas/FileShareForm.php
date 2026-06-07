<?php

namespace App\Filament\Resources\FileShares\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class FileShareForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('file_id')
                    ->relationship('file', 'name')
                    ->required(),
                Select::make('role_id')
                    ->relationship('role', 'name'),
                Select::make('user_id')
                    ->relationship('user', 'name'),
                Toggle::make('is_view_only')
                    ->required(),
                DateTimePicker::make('expires_at'),
            ]);
    }
}
