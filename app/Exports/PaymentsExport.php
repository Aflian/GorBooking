<?php

namespace App\Exports;

use App\Models\Payment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PaymentsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Payment::with('booking')
            ->where('payment_status', 'lunas')
            ->get()
            ->map(function ($payment) {
                return [
                    'Kode Booking' => $payment->booking->booking_code,
                    'Nama Penyewa' => $payment->booking->customer_name,
                    'Lapangan'     => $payment->booking->court->court_name,
                    'Total Bayar'  => $payment->amount,
                    'Metode'       => strtoupper($payment->payment_method),
                    'Tanggal'      => $payment->paid_at?->format('d-m-Y'),
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Kode Booking',
            'Nama Penyewa',
            'Lapangan',
            'Total Bayar',
            'Metode',
            'Tanggal',
        ];
    }
}
