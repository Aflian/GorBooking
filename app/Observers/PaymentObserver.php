<?php

namespace App\Observers;

use App\Models\Payment;

class PaymentObserver
{
    /**
     * Dipanggil saat payment dibuat
     */
    public function created(Payment $payment): void
    {
        $this->syncBookingStatus($payment);
    }

    /**
     * Dipanggil saat payment diupdate
     */
    public function updated(Payment $payment): void
    {
        // Hanya jalan jika status BERUBAH
        if ($payment->wasChanged('payment_status')) {
            $this->syncBookingStatus($payment);
        }
    }

    /**
     * Sinkron status booking dengan payment
     */
    private function syncBookingStatus(Payment $payment): void
    {
        if (!$payment->booking) {
            return;
        }

        if ($payment->payment_status === 'lunas') {
            $payment->booking->update([
                'payment_status' => 'lunas',
            ]);
        }

        if ($payment->payment_status === 'batal') {
            $payment->booking->update([
                'payment_status' => 'batal',
            ]);
        }
    }
}
