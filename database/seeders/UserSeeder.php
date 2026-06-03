<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@automotriz.com'],
            [
                'name' => 'Administrador',
                'email' => 'admin@automotriz.com',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'vendedor@automotriz.com'],
            [
                'name' => 'Vendedor',
                'email' => 'vendedor@automotriz.com',
                'password' => Hash::make('vendedor123'),
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'test@test.com'],
            [
                'name' => 'Usuario Test',
                'email' => 'test@test.com',
                'password' => Hash::make('12345678'),
                'email_verified_at' => now(),
            ]
        );

        if (User::count() < 13) {
            User::factory(10)->create();
        }
    }
}
