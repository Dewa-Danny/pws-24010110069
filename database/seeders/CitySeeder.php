<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\City;
use App\Models\Province;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $province = Province::where('code', 'MALUT')->firstOrFail();

        city::updateOrCreate([
            'province_id' => $province->id,
            'code' => '82.01',
            'name' => 'Kabupaten Halmahera Barat'
        ]);
        city::updateOrCreate([
            'province_id' => $province->id,
            'code' => '82.02',
            'name' => 'Kabupaten Halmahera Tengah'
        ]);
        city::updateOrCreate([
            'province_id' => $province->id,
            'code' => '82.03',
            'name' => 'Kabupaten Halmahera Utara'
        ]);
        city::updateOrCreate([
            'province_id' => $province->id,
            'code' => '82.71',
            'name' => 'Kota Ternate'
        ]);
    }
}
