<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CampusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $campuses = [
            [
                'id' => Str::uuid(),
                'name' => 'TUT — Soshanguve Campus',
                'city' => 'Pretoria',
                'latitude' => -25.5156,
                'longitude' => 28.0953,
            ],
            [
                'id' => Str::uuid(),
                'name' => 'TUT — Arcadia Campus',
                'city' => 'Pretoria',
                'latitude' => -25.7469,
                'longitude' => 28.1919,
            ],
            [
                'id' => Str::uuid(),
                'name' => 'TUT — Pretoria Campus',
                'city' => 'Pretoria',
                'latitude' => -25.7479,
                'longitude' => 28.2293,
            ],
            [
                'id' => Str::uuid(),
                'name' => 'UP — Hatfield Campus',
                'city' => 'Pretoria',
                'latitude' => -25.7545,
                'longitude' => 28.2315,
            ],
        ];

        DB::table('campuses')->insert($campuses);
    }
}
