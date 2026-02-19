<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Администратор
        User::updateOrCreate(
            ['email' => 'admin@contest.local'],
            [
                'name'     => 'Администратор',
                'password' => Hash::make('password'),
                'role'     => 'admin',
            ]
        );

        // Жюри
        User::updateOrCreate(
            ['email' => 'jury@contest.local'],
            [
                'name'     => 'Жюри',
                'password' => Hash::make('password'),
                'role'     => 'jury',
            ]
        );

        // Участники
        User::updateOrCreate(
            ['email' => 'participant1@contest.local'],
            [
                'name'     => 'Участник Один',
                'password' => Hash::make('password'),
                'role'     => 'participant',
            ]
        );

        User::updateOrCreate(
            ['email' => 'participant2@contest.local'],
            [
                'name'     => 'Участник Два',
                'password' => Hash::make('password'),
                'role'     => 'participant',
            ]
        );

        $this->command->info('Тестовые пользователи созданы:');
        $this->command->table(
            ['Email', 'Пароль', 'Роль'],
            [
                ['admin@contest.local',        'password', 'admin'],
                ['jury@contest.local',         'password', 'jury'],
                ['participant1@contest.local',  'password', 'participant'],
                ['participant2@contest.local',  'password', 'participant'],
            ]
        );
    }
}
