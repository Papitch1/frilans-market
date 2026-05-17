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
        // Создаем администратора
        User::create([
            'name' => 'Администратор',
            'email' => 'admin@freelancefire.ru',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'user_type' => 'admin',
        ]);

        // Создаем тестовых заказчиков
        User::create([
            'name' => 'Иван Заказчик',
            'email' => 'client@freelancefire.ru',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'user_type' => 'client',
            'phone' => '+7 (999) 123-45-67',
        ]);

        // Создаем тестовых фрилансеров
        User::create([
            'name' => 'Анна Фрилансер',
            'email' => 'freelancer@freelancefire.ru',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'user_type' => 'freelancer',
            'rating' => 4.8,
            'reviews_count' => 25,
        ]);

        User::create([
            'name' => 'Максим Разработчик',
            'email' => 'developer@freelancefire.ru',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'user_type' => 'freelancer',
            'rating' => 4.9,
            'reviews_count' => 18,
        ]);

        // Дополнительные тестовые пользователи
        User::factory(10)->create([
            'user_type' => 'client'
        ]);

        User::factory(15)->create([
            'user_type' => 'freelancer'
        ]);
    }
}
