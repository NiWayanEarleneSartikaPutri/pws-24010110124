<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\City;
use App\Models\District;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'city_code' => '71.71',
                'districts' => [
                    ['code' => '71.71.01', 'name' => 'Malalayang'],
                    ['code' => '71.71.02', 'name' => 'Sario'],
                ],
            ],
            [
                'city_code' => '71.72',
                'districts' => [
                    ['code' => '71.72.01', 'name' => 'Maesa'],
                    ['code' => '71.72.02', 'name' => 'Aertembaga'],
                ],
            ],
            [
                'city_code' => '71.73',
                'districts' => [
                    ['code' => '71.73.01', 'name' => 'Tomohon Selatan'],
                    ['code' => '71.73.02', 'name' => 'Tomohon Tengah'],
                ],
            ],
            [
                'city_code' => '71.74',
                'districts' => [
                    ['code' => '71.74.01', 'name' => 'Kotamobagu Barat'],
                    ['code' => '71.74.02', 'name' => 'Kotamobagu Timur'],
                ],
            ],
        ];

        foreach ($data as $item) {
            $city = City::where('code', $item['city_code'])->firstOrFail();

            foreach ($item['districts'] as $district) {
                District::updateOrCreate(
                    ['code' => $district['code']],
                    [
                        'city_id' => $city->id,
                        'name' => $district['name'],
                    ]
                );
            }
        }
    }
}