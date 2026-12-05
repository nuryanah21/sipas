<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'petugas@sipas.com'],
            [
                'name' => 'Petugas SIPAS',
                'password' => 'PetugasSipas123!',
                'role' => 'petugas',
            ]
        );

        User::firstOrCreate(
            ['email' => 'masyarakat@sipas.com'],
            [
                'name' => 'Masyarakat SIPAS',
                'password' => 'MasyarakatSipas123!',
                'role' => 'masyarakat',
            ]
        );
    }
}
