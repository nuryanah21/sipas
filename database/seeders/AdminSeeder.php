<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@sipas.com'],
            [
                'name' => 'Administrator SIPAS',
                'password' => Hash::make('AdminSipas123!'),
                'role' => 'admin',
            ]
        );
    }
}