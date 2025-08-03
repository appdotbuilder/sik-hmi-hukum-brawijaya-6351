<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Komisariat;
use App\Models\KaderProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            KomisariatSeeder::class,
            BidangSeeder::class,
        ]);

        // Create default administrator
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@hmihukumbrawijaya.org',
            'password' => Hash::make('password'),
            'role' => 'administrator',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $komisariat = Komisariat::first();

        KaderProfile::create([
            'user_id' => $admin->id,
            'nama' => 'Administrator System',
            'komisariat_id' => $komisariat->id,
            'jurusan' => 'Hukum',
            'pt' => 'Universitas Brawijaya',
            'profile_completed' => true,
            'verified_by_admin' => true,
        ]);

        // Create sample pengurus
        $pengurus = User::create([
            'name' => 'Pengurus HMI',
            'email' => 'pengurus@hmihukumbrawijaya.org',
            'password' => Hash::make('password'),
            'role' => 'pengurus',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        KaderProfile::create([
            'user_id' => $pengurus->id,
            'nama' => 'Pengurus Sample',
            'komisariat_id' => $komisariat->id,
            'jurusan' => 'Hukum',
            'pt' => 'Universitas Brawijaya',
            'golongan_darah' => 'A',
            'no_whatsapp' => '081234567890',
            'alamat_malang' => 'Jl. Sample No. 1, Malang',
            'profile_completed' => true,
            'verified_by_admin' => true,
        ]);

        // Create sample kader
        $kader = User::create([
            'name' => 'Kader HMI',
            'email' => 'kader@hmihukumbrawijaya.org',
            'password' => Hash::make('password'),
            'role' => 'kader',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        KaderProfile::create([
            'user_id' => $kader->id,
            'nama' => 'Kader Sample',
            'komisariat_id' => $komisariat->id,
            'jurusan' => 'Hukum',
            'pt' => 'Universitas Brawijaya',
            'golongan_darah' => 'B',
            'no_whatsapp' => '081234567891',
            'alamat_malang' => 'Jl. Kader No. 2, Malang',
            'profile_completed' => true,
            'verified_by_admin' => true,
        ]);
    }
}
