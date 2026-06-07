<?php

namespace App\Filament\Resources\Files\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\DateTimePicker;
use Filament\Notifications\Notification;
use Filament\Actions\Action;
class FilesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('location')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('category.name')
                    ->searchable(),
                TextColumn::make('user.name')
                    ->searchable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending_approval' => 'warning',
                        'approved' => 'success',
                        'signed' => 'info',
                        default => 'gray',
                    })
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('Share')
                    ->icon('heroicon-m-share')
                    ->color('success')
                    ->form([
                        Select::make('role_id')
                            ->options(\App\Models\Role::pluck('name', 'id'))
                            ->label('Share with Role (Optional)')
                            ->nullable(),
                        Select::make('user_id')
                            ->options(\App\Models\User::pluck('name', 'id'))
                            ->label('Share with Specific User (Optional)')
                            ->searchable()
                            ->nullable(),
                        Toggle::make('is_view_only')
                            ->label('View Only (No Download)')
                            ->default(true),
                        DateTimePicker::make('expires_at')
                            ->label('Access Expires At (Optional)')
                            ->nullable(),
                    ])
                    ->action(function ($record, array $data): void {
                        $record->shares()->create([
                            'role_id'      => $data['role_id'],
                            'user_id'      => $data['user_id'],
                            'is_view_only' => $data['is_view_only'],
                            'expires_at'   => $data['expires_at'],
                        ]);
                        
                        Notification::make()
                            ->title('File shared successfully!')
                            ->success()
                            ->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
