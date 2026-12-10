<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Province;

class ProvinceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Province::updateOrCreate([
            'code' => 'NTB', 'name' => 'Nusa Tenggara Barat'
        ]);
        Province::updateOrCreate([
            'code' => 'NTT', 'name' => 'Nusa Tenggara Timur'
        ]);
        Province::updateOrCreate([
            'code' => 'MALUT', 'name' => 'Maluku Utara'
        ]);
        
    }
}
