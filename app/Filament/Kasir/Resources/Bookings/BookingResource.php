<?php

namespace App\Filament\Kasir\Resources\Bookings;

use App\Filament\Kasir\Resources\Bookings\Pages\CreateBooking;
use App\Filament\Kasir\Resources\Bookings\Pages\EditBooking;
use App\Filament\Kasir\Resources\Bookings\Pages\ListBookings;
use App\Filament\Kasir\Resources\Bookings\Schemas\BookingForm;
use App\Filament\Kasir\Resources\Bookings\Tables\BookingsTable;
use App\Models\Booking;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return BookingForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BookingsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

     /**
     * Admin & Kasir boleh lihat booking
     */
    public static function canViewAny(): bool
    {
        return auth()->user()?->isAdmin() || auth()->user()?->isKasir();
    }

    /**
     * ⛔ Booking tidak dibuat dari panel
     */
    public static function canCreate(): bool
    {
        return false;
    }

    /**
     * ⛔ Booking tidak bisa diedit
     */
    public static function canEdit($record): bool
    {
        return false;
    }

    /**
     * ⛔ Booking tidak bisa dihapus
     */
    public static function canDelete($record): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBookings::route('/'),
            'create' => CreateBooking::route('/create'),
            'edit' => EditBooking::route('/{record}/edit'),
        ];
    }
}
