<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin_uks'],
            [
                'name' => 'Admin UKS',
                'role' => 'admin',
                'email' => null,
                'password' => Hash::make('password123'),
            ]
        );

        User::updateOrCreate(
            ['username' => 'petugas_uks'],
            [
                'name' => 'Petugas UKS',
                'role' => 'user',
                'email' => null,
                'password' => Hash::make('password123'),
            ]
        );

        $this->call(UksSeeder::class);
    }
}