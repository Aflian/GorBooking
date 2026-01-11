<?php

namespace App\Filament\Resources\Courts\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CourtForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('court_name')
                    ->label('Nama Lapangan')
                    ->required()
                    ->maxLength(100),

                Select::make('court_type')
                    ->label('Jenis Lantai')
                    ->options([
                        'vinyl' => 'Vinyl',
                        'karpet' => 'Karpet',
                        'kayu' => 'Kayu',
                    ])
                    ->required(),

                TextInput::make('price_per_hour')
                    ->label('Harga / Jam')
                    ->numeric()
                    ->prefix('Rp')
                    ->required(),

                Select::make('status')
                    ->label('Status Lapangan')
                    ->options([
                        'aktif' => 'Aktif',
                        'maintenance' => 'Maintenance',
                        'nonaktif' => 'Nonaktif',
                    ])
                    ->default('aktif')
                    ->required(),
            ]);
    }
}
