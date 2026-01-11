<?php

namespace App\Filament\Resources\OperationalTimes\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class OperationalTimeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('day')
                ->label('Hari')
                ->options([
                    'senin'  => 'Senin',
                    'selasa' => 'Selasa',
                    'rabu'   => 'Rabu',
                    'kamis'  => 'Kamis',
                    'jumat'  => 'Jumat',
                    'sabtu'  => 'Sabtu',
                    'minggu' => 'Minggu',
                ])
                ->required(),

            TimePicker::make('open_time')
                ->label('Jam Buka')
                ->required(),

            TimePicker::make('close_time')
                ->label('Jam Tutup')
                ->required(),

            Toggle::make('is_active')
                ->label('Aktif')
                ->default(true),
            ]);
    }
}
