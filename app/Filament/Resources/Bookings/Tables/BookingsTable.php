<?php

namespace App\Filament\Resources\Bookings\Tables;

use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;

class BookingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('booking_code')
                ->label('Kode')
                ->searchable(),

            TextColumn::make('customer_name')
                ->label('Nama')
                ->searchable(),

            TextColumn::make('court.court_name')
                ->label('Lapangan'),

            TextColumn::make('booking_date')
                ->label('Tanggal')
                ->date('d M Y')
                ->sortable(),

            TextColumn::make('start_time')
                ->label('Mulai'),

            TextColumn::make('end_time')
                ->label('Selesai'),

            BadgeColumn::make('payment_status')
                ->label('Status')
                ->colors([
                    'warning' => 'pending',
                    'success' => 'lunas',
                    'danger' => 'batal',
                ]),
        ])
        ->recordActions([
            ViewAction::make(),
            ]);
    }
}
