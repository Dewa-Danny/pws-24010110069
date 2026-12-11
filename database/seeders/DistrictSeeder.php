<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'city_code' => '82.01',
                'districts' => [
                    ['code' => '82.01.01', 'name' => 'Jailolo'],
                    ['code' => '82.01.02', 'name' => 'Loloda'],
                ],
            ],
            [
                'city_code' => '82.02',
                'districts' => [
                    ['code' => '82.02.01', 'name' => 'Weda'],
                    ['code' => '82.02.02', 'name' => 'Patani'],
                ],
            ],
            [
                'city_code' => '82.03',
                'districts' => [
                    ['code' => '82.03.08', 'name' => 'Malifut'],
                    ['code' => '82.03.09', 'name' => 'Loloda Utara'],
                ],
            ],
            [
                'city_code' => '82.71',
                'districts' => [
                    ['code' => '82.71.01', 'name' => 'Pulau Ternate'],
                    ['code' => '82.71.02', 'name' => 'Kota Ternate Selatan'],
                ],
            ],
        ];

        foreach ($data as $item) {
            $city = City::where('code', $item['city_code'])->firstOrFail();

            foreach ($item['districts'] as $district) {
                District::updateOrCreate(
                    [
                        'city_id' => $city->id,
                        'code' => $district['code'],
                    ],
                    [
                        'name' => $district['name'],
                    ]
                );
            }
        }
    }
}
