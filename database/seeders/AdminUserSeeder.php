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
            ['email' => 'admin@healthcare.com'],
            [
                'name'     => 'Admin',
                'email'    => 'admin@healthcare.com',
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
            ]
        );
    }
}
