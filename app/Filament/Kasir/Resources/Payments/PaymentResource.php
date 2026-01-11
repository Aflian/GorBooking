<?php

namespace App\Filament\Kasir\Resources\Payments;

use App\Filament\Kasir\Resources\Payments\Pages\CreatePayment;
use App\Filament\Kasir\Resources\Payments\Pages\EditPayment;
use App\Filament\Kasir\Resources\Payments\Pages\ListPayments;
use App\Filament\Kasir\Resources\Payments\Schemas\PaymentForm;
use App\Filament\Kasir\Resources\Payments\Tables\PaymentsTable;
use App\Models\Payment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PaymentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PaymentsTable::configure($table);
    }
    public static function canViewAny(): bool
    {
        return auth()->user()?->isAdmin() || auth()->user()?->isKasir();
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->isAdmin() || auth()->user()?->isKasir();
    }

    public static function canEdit($record): bool
    {
        return auth()->user()?->isAdmin() || auth()->user()?->isKasir();
    }

    /**
     * ⛔ Kasir tidak boleh delete
     */
    public static function canDelete($record): bool
    {
        return auth()->user()?->isAdmin();
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPayments::route('/'),
            'create' => CreatePayment::route('/create'),
            'edit' => EditPayment::route('/{record}/edit'),
        ];
    }
}
