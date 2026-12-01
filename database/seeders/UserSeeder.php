<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@hallouks.test'],
            [
                'name' => 'Petugas UKS',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'guru@hallouks.test'],
            [
                'name' => 'Guru Piket',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );
    }
}
