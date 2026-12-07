<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AppTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Группа
        DB::table('groups')->insert([
            'id' => 1,
            'name' => 'ИСП-8-24',
            'course' => 2,
            'specialty' => 'Информационные системы и программирование',
        ]);

        // 2. Студент (добавлено обязательное поле status)
        DB::table('students')->insert([
            'id' => 1,
            'full_name' => 'Иванов Иван',
            'group_id' => 1,
            'form' => 'Бюджет',
            'status' => 'Активен', // <-- ДОБАВЛЕНО
        ]);

        // 3. Преподаватель
        DB::table('teachers')->insert([
            'id' => 1,
            'full_name' => 'Кондакова Елена',
            'department' => 'ИСП',
            'position' => 'Преподаватель',
        ]);

        // 4. Дисциплина
        DB::table('disciplines')->insert([
            'id' => 1,
            'name' => 'МДК.05.02',
            'department' => 'ИСП',
            'hours' => 120,
        ]);
    }

    // ==========================================
    // ТЕСТ 1. Главная страница
    // ==========================================
    public function test_home_page_loads_successfully()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Информационная система колледжа');
        $response->assertSee('Войти');
    }

    // ==========================================
    // ТЕСТ 2. API главной страницы
    // ==========================================
    public function test_home_data_api_returns_json()
    {
        $response = $this->getJson('/api/home-data');

        $response->assertStatus(200);
        $response->assertJsonFragment(['full_name' => 'Иванов Иван']);
    }

    // ==========================================
    // ТЕСТ 3. API журнала
    // ==========================================
    public function test_journal_api_returns_students()
    {
        $response = $this->getJson('/api/journal/1');

        $response->assertStatus(200);
        $response->assertJsonFragment(['discipline_name' => 'МДК.05.02']);
        $response->assertJsonFragment(['full_name' => 'Иванов Иван']);
    }

    // ==========================================
    // ТЕСТ 4. Сохранение оценки
    // ==========================================
    public function test_teacher_can_save_grade()
    {
        $payload = [
            'student_id' => 1,
            'discipline_id' => 1,
            'grade' => 5,
        ];

        $response = $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)
                         ->postJson('/save-grade', $payload);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $this->assertDatabaseHas('grades', [
            'student_id' => 1,
            'discipline_id' => 1,
            'grade' => 5,
        ]);
    }

    // ==========================================
    // ТЕСТ 5. Обновление оценки
    // ==========================================
    public function test_teacher_can_update_existing_grade()
    {
        DB::table('grades')->insert([
            'student_id' => 1,
            'discipline_id' => 1,
            'grade' => 4,
            'date' => now(),
        ]);

        $response = $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)
                         ->postJson('/save-grade', [
                             'student_id' => 1,
                             'discipline_id' => 1,
                             'grade' => 5,
                         ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('grades', [
            'student_id' => 1,
            'discipline_id' => 1,
            'grade' => 5,
        ]);
        $this->assertDatabaseCount('grades', 1);
    }

    // ==========================================
    // ТЕСТ 6. Валидация оценки
    // ==========================================
    public function test_grade_validation_rejects_invalid_value()
    {
        $response = $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)
                         ->postJson('/save-grade', [
                             'student_id' => 1,
                             'discipline_id' => 1,
                             'grade' => 10,
                         ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('grade');
    }

    // ==========================================
    // ТЕСТ 7. Посещаемость
    // ==========================================
    public function test_teacher_can_save_attendance()
    {
        $response = $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)
                         ->postJson('/save-attendance', [
                             'student_id' => 1,
                             'status' => 'Был',
                         ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $this->assertDatabaseHas('attendance', [
            'student_id' => 1,
            'status' => 'Был',
            'date' => date('Y-m-d'),
        ]);
    }

    // ==========================================
    // ТЕСТ 8. Статистика
    // ==========================================
    public function test_stats_api_returns_correct_counts()
    {
        // Добавлено поле status для новых студентов
        DB::table('students')->insert([
            ['id' => 2, 'full_name' => 'Петров Петр', 'group_id' => 1, 'form' => 'Бюджет', 'status' => 'Активен'],
            ['id' => 3, 'full_name' => 'Сидоров Сидор', 'group_id' => 1, 'form' => 'Бюджет', 'status' => 'Активен'],
        ]);

        DB::table('grades')->insert([
            ['student_id' => 1, 'discipline_id' => 1, 'grade' => 5, 'date' => now()],
            ['student_id' => 2, 'discipline_id' => 1, 'grade' => 5, 'date' => now()],
            ['student_id' => 3, 'discipline_id' => 1, 'grade' => 2, 'date' => now()],
        ]);

        $response = $this->getJson('/api/stats/1');

        $response->assertStatus(200);
        $response->assertJson([
            'c5' => 2,
            'c4' => 0,
            'c3' => 0,
            'c2' => 1,
        ]);
    }
}