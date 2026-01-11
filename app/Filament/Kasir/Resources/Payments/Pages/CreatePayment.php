<?php

namespace App\Filament\Kasir\Resources\Payments\Pages;

use App\Filament\Kasir\Resources\Payments\PaymentResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePayment extends CreateRecord
{
    protected static string $resource = PaymentResource::class;
    protected function mutateFormDataBeforeCreate(array $data): array
{
    $data['handled_by'] = auth()->id();
    return $data;
}

protected function mutateFormDataBeforeSave(array $data): array
{
    $data['handled_by'] = auth()->id();
    return $data;
}
}
