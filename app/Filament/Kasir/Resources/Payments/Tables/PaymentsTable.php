<?php

namespace App\Filament\Kasir\Resources\Payments\Tables;

use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;

class PaymentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('booking.booking_code')
                    ->label('Kode Booking')
                    ->searchable(),

                TextColumn::make('booking.customer_name')
                    ->label('Nama'),

                TextColumn::make('payment_method')
                    ->label('Metode'),

                TextColumn::make('amount')
                    ->label('Jumlah')
                    ->money('IDR'),

                BadgeColumn::make('payment_status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'lunas',
                        'danger'  => 'batal',
                    ]),

                TextColumn::make('paid_at')
                    ->label('Tanggal')
                    ->dateTime('d M Y H:i'),
            ])
            ->defaultSort('paid_at', 'desc');
    }
}
