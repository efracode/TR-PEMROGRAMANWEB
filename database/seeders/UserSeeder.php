<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@toko.com'],
            ['name' => 'Admin Toko', 'password' => 'whisky12345', 'role' => 'admin'],
        );

        User::updateOrCreate(
            ['email' => 'kasir@toko.com'],
            ['name' => 'Kasir Toko', 'password' => 'password', 'role' => 'kasir'],
        );
    }
}
