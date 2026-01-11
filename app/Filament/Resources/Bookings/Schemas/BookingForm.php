<?php

namespace App\Filament\Resources\Bookings\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Schema;

class BookingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('booking_code')
                ->label('Kode Booking')
                ->disabled(),

            TextInput::make('customer_name')
                ->label('Nama Penyewa')
                ->disabled(),

            TextInput::make('customer_phone')
                ->label('No. HP')
                ->disabled(),

            Select::make('court_id')
                ->label('Lapangan')
                ->relationship('court', 'court_name')
                ->disabled(),

            DatePicker::make('booking_date')
                ->label('Tanggal')
                ->disabled(),

            TextInput::make('start_time')
                ->label('Jam Mulai')
                ->disabled(),

            TextInput::make('end_time')
                ->label('Jam Selesai')
                ->disabled(),

            TextInput::make('duration')
                ->label('Durasi (Jam)')
                ->disabled(),

            TextInput::make('total_price')
                ->label('Total Harga')
                ->prefix('Rp')
                ->disabled(),

            Select::make('payment_status')
                ->label('Status Pembayaran')
                ->options([
                    'pending' => 'Pending',
                    'lunas' => 'Lunas',
                    'batal' => 'Batal',
                ])
                ->disabled(),
            ]);
    }
}
