<?php

namespace App\Filament\Resources\OperationalTimes\Pages;

use App\Filament\Resources\OperationalTimes\OperationalTimeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListOperationalTimes extends ListRecords
{
    protected static string $resource = OperationalTimeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
