<?php

namespace App\Filament\Widgets;

use App\Models\Payment;
use Filament\Widgets\ChartWidget;

class MonthlyRevenueChart extends ChartWidget
{
    // protected static ?string $heading = 'Pendapatan Bulanan';

    protected function getData(): array
    {
        $data = Payment::selectRaw('MONTH(paid_at) as month, SUM(amount) as total')
            ->whereYear('paid_at', now()->year)
            ->where('payment_status', 'lunas')
            ->groupBy('month')
            ->pluck('total', 'month');

        return [
            'datasets' => [
                [
                    'label' => 'Pendapatan',
                    'data' => array_values($data->toArray()),
                ],
            ],
            'labels' => array_map(
                fn ($m) => date('F', mktime(0, 0, 0, $m, 1)),
                array_keys($data->toArray())
            ),
        ];
    }
    

    protected function getType(): string
    {
        return 'bar';
    }
}
