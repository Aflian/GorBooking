<?php

namespace App\Filament\Widgets;

use App\Models\Payment;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RevenueStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $todayRevenue = Payment::whereDate('paid_at', today())
            ->where('payment_status', 'lunas')
            ->sum('amount');

        $monthlyRevenue = Payment::whereMonth('paid_at', now()->month)
            ->whereYear('paid_at', now()->year)
            ->where('payment_status', 'lunas')
            ->sum('amount');

        return [
            Stat::make('Pendapatan Hari Ini', 'Rp ' . number_format($todayRevenue)),
            Stat::make('Pendapatan Bulan Ini', 'Rp ' . number_format($monthlyRevenue)),
            Stat::make(
                'Total Transaksi',
                Payment::where('payment_status', 'lunas')->count()
            ),
        ];
    }
}
