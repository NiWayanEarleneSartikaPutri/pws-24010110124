<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Province;

class ProvinceSeeder extends Seeder
{
    public function run(): void
    {
        Province::updateOrCreate(
            ['code' => 'NTB'],
            ['name' => 'Nusa Tenggara Barat']
        );

        Province::updateOrCreate(
            ['code' => 'NTT'],
            ['name' => 'Nusa Tenggara Timur']
        );

        Province::updateOrCreate(
            ['code' => 'SULUT'],
            ['name' => 'Sulawesi Utara']
        );
    }
}