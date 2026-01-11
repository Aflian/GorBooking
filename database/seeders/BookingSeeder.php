<?php

namespace Database\Seeders;

use App\Models\Court;
use App\Models\Booking;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courts = Court::all();

        foreach ($courts as $court) {
            for ($i = 1; $i <= 3; $i++) {
                Booking::create([
                    'booking_code' => 'GOR-' . strtoupper(Str::random(6)),
                    'customer_name' => 'User ' . $i,
                    'customer_phone' => '0812345678' . $i,
                    'court_id' => $court->id,
                    'booking_date' => now()->toDateString(),
                    'start_time' => '09:00',
                    'end_time' => '11:00',
                    'duration' => 2,
                    'total_price' => $court->price_per_hour * 2,
                    'payment_status' => 'pending',
                ]);
            }
        }
    }
}
