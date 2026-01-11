<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kasir = User::where('role', 'kasir')->first();

        $bookings = Booking::take(5)->get();

        foreach ($bookings as $booking) {
            Payment::create([
                'booking_id' => $booking->id,
                'payment_method' => 'transfer',
                'amount' => $booking->total_price,
                'payment_status' => 'lunas',
                'paid_at' => now(),
                'handled_by' => $kasir?->id,
            ]);
        }
    }
}
