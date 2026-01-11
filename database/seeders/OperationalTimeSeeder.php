<?php

namespace Database\Seeders;

use App\Models\OperationalTime;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class OperationalTimeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $days = [
            'senin','selasa','rabu','kamis','jumat','sabtu','minggu'
        ];

        foreach ($days as $day) {
            OperationalTime::create([
                'day' => $day,
                'open_time' => '07:00',
                'close_time' => '22:00',
                'is_active' => true,
            ]);
        }
    }
}
