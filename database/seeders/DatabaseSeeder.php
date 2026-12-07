<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Группа (только 1)
        DB::table('groups')->insert([
            ['id' => 1, 'name' => 'ИСП-8-24', 'course' => 3, 'specialty' => 'Разработка веб и мультимедийных приложений'],
        ]);

        // 2. Студенты (5 человек)
        DB::table('students')->insert([
            ['id' => 1, 'full_name' => 'Арсений Топорков', 'group_id' => 1, 'form' => 'Бюджет', 'status' => 'Активен'],
            ['id' => 2, 'full_name' => 'Тимур Раджабов', 'group_id' => 1, 'form' => 'Бюджет', 'status' => 'Активен'],
            ['id' => 3, 'full_name' => 'Ксения Долговых', 'group_id' => 1, 'form' => 'Бюджет', 'status' => 'Активен'],
            ['id' => 4, 'full_name' => 'Михаил Курочкин', 'group_id' => 1, 'form' => 'Контракт', 'status' => 'Активен'],
            ['id' => 5, 'full_name' => 'Давид Огонесян', 'group_id' => 1, 'form' => 'Контракт', 'status' => 'Активен'],
        ]);
        // 3. Преподаватели
        DB::table('teachers')->insert([
            ['id' => 1, 'full_name' => 'Кондакова Ирина Владимировна', 'department' => 'ИТ', 'position' => 'Преподаватель'],
            ['id' => 2, 'full_name' => 'Фадеева Любовь Васильевна', 'department' => 'ИТ', 'position' => 'Преподаватель'],
            ['id' => 3, 'full_name' => 'Галимова Алина Эдуардовна', 'department' => 'ИТ', 'position' => 'Преподаватель'],
        ]);

        // 4. Дисциплины (Точно по твоему списку)
        DB::table('disciplines')->insert([
            ['id' => 1, 'name' => 'МДК.05.02 Разработка кода информационных систем', 'department' => 'ИТ', 'hours' => 144],
            ['id' => 2, 'name' => 'Проектирование и дизайн информационных систем', 'department' => 'ИТ', 'hours' => 108],
            ['id' => 3, 'name' => 'МДК.05.03 Тестирование информационных систем', 'department' => 'ИТ', 'hours' => 72],
        ]);

        // 5. Стартовые оценки (у всех разные, преподы привязаны правильно)
        DB::table('grades')->insert([
            ['student_id' => 1, 'discipline_id' => 1, 'grade' => 5, 'date' => date('Y-m-d')], // Арсений: МДК.05.02 - Кондакова
            ['student_id' => 2, 'discipline_id' => 2, 'grade' => 4, 'date' => date('Y-m-d')], // Тимур: Дизайн - Фадеева
            ['student_id' => 3, 'discipline_id' => 3, 'grade' => 5, 'date' => date('Y-m-d')], // Ксения: Тестирование - Кондакова
            ['student_id' => 4, 'discipline_id' => 1, 'grade' => 3, 'date' => date('Y-m-d')], // Михаил: МДК.05.02 - Кондакова
            ['student_id' => 5, 'discipline_id' => 2, 'grade' => 2, 'date' => date('Y-m-d')], // Давид: Дизайн - Фадеева
        ]);
    }
}