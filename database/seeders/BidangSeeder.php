<?php

namespace Database\Seeders;

use App\Models\Bidang;
use Illuminate\Database\Seeder;

class BidangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bidangs = [
            ['name' => 'Pembinaan Anggota', 'code' => 'PA'],
            ['name' => 'Penelitian dan Pengembangan', 'code' => 'LITBANG'],
            ['name' => 'Pengabdian dan Pemberdayaan Keilmuan', 'code' => 'P2K'],
            ['name' => 'Pengkaderan dan Pengorganisasian', 'code' => 'PP'],
            ['name' => 'Pengembangan Teknologi dan Kewirausahaan Pemuda', 'code' => 'PTKP'],
            ['name' => 'Kajian dan Pengembangan Profesi', 'code' => 'KPP'],
        ];

        foreach ($bidangs as $bidang) {
            Bidang::create($bidang);
        }
    }
}