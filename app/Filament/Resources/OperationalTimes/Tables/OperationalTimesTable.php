<?php

namespace App\Filament\Resources\OperationalTimes\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OperationalTimesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('day')
                ->label('Hari')
                ->sortable(),

            TextColumn::make('open_time')
                ->label('Jam Buka')
                ->time('H:i'),

            TextColumn::make('close_time')
                ->label('Jam Tutup')
                ->time('H:i'),

            IconColumn::make('is_active')
                ->label('Aktif')
                ->boolean(),

            TextColumn::make('created_at')
                ->label('Dibuat')
                ->date('d M Y')
                ->toggleable(isToggledHiddenByDefault: true),

            TextColumn::make('updated_at')
                ->label('Diubah')
                ->date('d M Y')
                ->toggleable(isToggledHiddenByDefault: true),
        ])
        ->recordActions([
            EditAction::make(),
        ])
        ->toolbarActions([
            BulkActionGroup::make([
                DeleteBulkAction::make(),
            ]),
            ]);
    }
}
