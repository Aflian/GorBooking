<?php

namespace App\Filament\Kasir\Widgets;

use App\Models\Booking;
use App\Models\Payment;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class KasirStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $today = now()->toDateString();
        return [
            Stat::make(
                'Booking Pending Hari Ini',
                Booking::whereDate('booking_date', $today)
                    ->where('payment_status', 'pending')
                    ->count()
            )
                ->description('Perlu ditindaklanjuti')
                ->color('warning'),

            Stat::make(
                'Pembayaran Hari Ini',
                'Rp ' . number_format(
                    Payment::whereDate('paid_at', $today)
                        ->where('payment_status', 'lunas')
                        ->sum('amount')
                )
            )
                ->description('Total lunas hari ini')
                ->color('success'),

            Stat::make(
                'Booking Lunas Hari Ini',
                Booking::whereDate('booking_date', $today)
                    ->where('payment_status', 'lunas')
                    ->count()
            )
                ->description('Sudah dibayar')
                ->color('primary'),
        ];
    }
}
