<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@solarmap.test'],
            [
                'name' => 'SolarMap Admin',
                'password' => Hash::make('Admin@123'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'demo@solarmap.test'],
            [
                'name' => 'Demo User',
                'password' => Hash::make('Demo@123'),
                'is_admin' => false,
                'email_verified_at' => now(),
            ]
        );
    }
}
