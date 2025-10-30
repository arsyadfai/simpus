<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@simpus.test'],
            [
                'name' => 'Admin SIMPUS',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );
    }
}
