<?php

namespace App\Filament\Resources\Files\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class FileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                FileUpload::make('location')
                    ->label('Upload File')
                    ->disk('public')
                    ->directory('uploaded_files')
                    ->required()
                    ->live()
                    ->afterStateUpdated(function ($set, $state) {
                        if (is_array($state)) {
                            $file = reset($state);
                            if ($file instanceof TemporaryUploadedFile) {
                                $set('name', $file->getClientOriginalName());
                            }
                        } elseif ($state instanceof TemporaryUploadedFile) {
                            $set('name', $state->getClientOriginalName());
                        }
                    }),
                Textarea::make('details')
                    ->columnSpanFull(),
                Textarea::make('content_extracted')
                    ->columnSpanFull(),
                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->required(),
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                Select::make('status')
                    ->options([
                        'pending_approval' => 'Pending Approval',
                        'approved'         => 'Approved',
                        'signed'           => 'Signed',
                    ])
                    ->required()
                    ->default('pending_approval'),
            ]);
    }
}
