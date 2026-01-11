<?php

namespace App\Filament\Resources\OperationalTimes\Pages;

use App\Filament\Resources\OperationalTimes\OperationalTimeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditOperationalTime extends EditRecord
{
    protected static string $resource = OperationalTimeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
