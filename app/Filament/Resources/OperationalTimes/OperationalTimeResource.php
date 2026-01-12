<?php

namespace App\Filament\Resources\OperationalTimes;

use App\Filament\Resources\OperationalTimes\Pages\CreateOperationalTime;
use App\Filament\Resources\OperationalTimes\Pages\EditOperationalTime;
use App\Filament\Resources\OperationalTimes\Pages\ListOperationalTimes;
use App\Filament\Resources\OperationalTimes\Schemas\OperationalTimeForm;
use App\Filament\Resources\OperationalTimes\Tables\OperationalTimesTable;
use App\Models\OperationalTime;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class OperationalTimeResource extends Resource
{
    protected static ?string $model = OperationalTime::class;
    protected static ?string $navigationLabel = 'MANAJEMEN OPERASIONAL';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return OperationalTimeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OperationalTimesTable::configure($table);
    }

    public static function canViewAny(): bool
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
            'index' => ListOperationalTimes::route('/'),
            'create' => CreateOperationalTime::route('/create'),
            'edit' => EditOperationalTime::route('/{record}/edit'),
        ];
    }
}
