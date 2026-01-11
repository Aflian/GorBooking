<?php

namespace App\Filament\Kasir\Resources\Payments\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('booking_id')
                ->label('Kode Booking')
                ->relationship('booking', 'booking_code')
                ->searchable()
                ->required(),

            Select::make('payment_method')
                ->label('Metode Pembayaran')
                ->options([
                    'cash' => 'Cash',
                    'transfer' => 'Transfer',
                    'qris' => 'QRIS',
                ])
                ->required(),

            TextInput::make('amount')
                ->label('Jumlah Bayar')
                ->numeric()
                ->prefix('Rp')
                ->required(),

            Select::make('payment_status')
                ->label('Status Pembayaran')
                ->options([
                    'pending' => 'Pending',
                    'lunas' => 'Lunas',
                    'batal' => 'Batal',
                ])
                ->default('pending')
                ->required(),

            DateTimePicker::make('paid_at')
                ->label('Waktu Pembayaran')
                ->default(now())
                ->required(),
            ]);
    }
}
