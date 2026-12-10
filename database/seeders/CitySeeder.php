<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\City;
use App\Models\Province;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $province = Province::where('code', 'SULUT')->firstOrFail();

        $cities = [
            ['code' => '71.71', 'name' => 'Kota Manado'],
            ['code' => '71.72', 'name' => 'Kota Bitung'],
            ['code' => '71.73', 'name' => 'Kota Tomohon'],
            ['code' => '71.74', 'name' => 'Kota Kotamobagu'],
        ];

        foreach ($cities as $city) {
            City::updateOrCreate(
                ['code' => $city['code']],
                [
                    'province_id' => $province->id,
                    'name' => $city['name'],
                ]
            );
        }
    }
}