<?php

namespace Database\Seeders;

use App\Models\Komisariat;
use Illuminate\Database\Seeder;

class KomisariatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Komisariat::create([
            'name' => 'Hukum Brawijaya',
            'code' => 'HB',
            'description' => 'Komisariat HMI Hukum Universitas Brawijaya',
        ]);
    }
}