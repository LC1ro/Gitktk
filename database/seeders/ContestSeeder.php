<?php

namespace Database\Seeders;

use App\Models\Contest;
use Illuminate\Database\Seeder;

class ContestSeeder extends Seeder
{
    public function run(): void
    {
        Contest::updateOrCreate(
            ['title' => 'Открытый конкурс работ 2024'],
            [
                'description' => 'Ежегодный открытый конкурс творческих и научных работ. Принимаются работы в форматах PDF, ZIP, PNG, JPG.',
                'deadline_at' => now()->addMonths(3),
                'is_active'   => true,
            ]
        );

        Contest::updateOrCreate(
            ['title' => 'Конкурс студенческих проектов'],
            [
                'description' => 'Конкурс для студентов высших учебных заведений.',
                'deadline_at' => now()->addMonth(),
                'is_active'   => true,
            ]
        );

        $this->command->info('Тестовые конкурсы созданы.');
    }
}
