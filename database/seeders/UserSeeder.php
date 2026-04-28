<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Создаём администратора
        User::create([
            'name' => 'Администратор',
            'email' => 'admin@mellow.ru',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Создаём обычного пользователя
        User::create([
            'name' => 'Тестовый пользователь',
            'email' => 'user@mellow.ru',
            'password' => Hash::make('user123'),
            'role' => 'user',
        ]);
    }
}
