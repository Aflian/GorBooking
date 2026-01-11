<?php

namespace App\Filament\Kasir\Resources\Bookings\Tables;

use Filament\Tables\Table;

use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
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
                    ->label('Kode Booking')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('customer_name')
                    ->label('Nama'),

                TextColumn::make('customer_phone')
                    ->label('No HP'),

                TextColumn::make('court.court_name')
                    ->label('Lapangan'),

                TextColumn::make('booking_date')
                    ->label('Tanggal')
                    ->date('d M Y'),

                TextColumn::make('start_time')
                    ->label('Mulai'),

                TextColumn::make('end_time')
                    ->label('Selesai'),

                BadgeColumn::make('payment_status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'lunas',
                        'danger'  => 'batal',
                    ]),
            ])
            ->defaultSort('booking_date', 'desc')
            ->recordActions([
                Action::make('pay')
                    ->label('Bayar')
                    ->icon(Heroicon::Banknotes)
                    ->color('success')
                    ->visible(fn ($record) => $record->payment_status === 'pending')
                    ->url(fn ($record) =>
                        route('filament.kasir.resources.payments.create', [
                            'booking_id' => $record->id,
                        ])
                    ),
            ]);
          
    }
}
