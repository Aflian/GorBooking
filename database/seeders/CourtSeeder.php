<?php

namespace Database\Seeders;

use App\Models\Court;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CourtSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courts = [
            ['court_name' => 'Lapangan 1', 'court_type' => 'vinyl', 'price_per_hour' => 50000],
            ['court_name' => 'Lapangan 2', 'court_type' => 'karpet', 'price_per_hour' => 60000],
            ['court_name' => 'Lapangan 3', 'court_type' => 'kayu', 'price_per_hour' => 70000],
        ];

        foreach ($courts as $court) {
            Court::create(array_merge($court, [
                'status' => 'aktif',
            ]));
        }
    }
}
