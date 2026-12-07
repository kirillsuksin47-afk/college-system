<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\AttendanceController;
use Illuminate\Http\Request;

Route::get('/', function (Request $request) {
    $students = DB::table('students')->where('group_id', 1)->get();
    $groups = DB::table('groups')->where('id', 1)->get();
    $teachers = DB::table('teachers')->get();
    $disciplines = DB::table('disciplines')->get();
    
    // Получаем дату из запроса (если нет — сегодняшнюю)
    $attendanceDate = $request->input('date', date('Y-m-d'));
    
    // Ищем посещаемость на выбранную дату
    $attendanceToday = DB::table('attendance')
        ->where('date', $attendanceDate)
        ->get()
        ->keyBy('student_id'); 

    return view('index', compact('students', 'groups', 'teachers', 'disciplines', 'attendanceToday', 'attendanceDate'));
});

// API для Главной страницы
Route::get('/api/home-data', function () {
    $students = DB::table('students')->where('group_id', 1)->get();
    $data = [];
    
    foreach ($students as $index => $s) {
        $discId = ($index % 3) + 1; 
        $disc = DB::table('disciplines')->find($discId);
        
        $teacherId = 1;
        if ($discId == 2) $teacherId = 2;
        if ($discId == 3) $teacherId = 1;
        
        if ($s->full_name === 'Михаил Курочкин') {
            $teacherId = 3; 
        }

        $teacher = DB::table('teachers')->find($teacherId); 
        $grade = DB::table('grades')->where('student_id', $s->id)->where('discipline_id', $discId)->first();
        
        $data[] = [
            'full_name' => $s->full_name,
            'group' => 'ИСП-8-24',
            'discipline' => $disc ? $disc->name : 'Дисциплина',
            'teacher' => $teacher ? $teacher->full_name : 'Преподаватель',
            'grade' => $grade ? $grade->grade : null
        ];
    }
    return response()->json($data);
});

// API для Журнала
Route::get('/api/journal/{discipline_id}', function ($discipline_id) {
    $students = DB::table('students')->where('group_id', 1)->get();
    $grades = DB::table('grades')->where('discipline_id', $discipline_id)->get()->keyBy('student_id');
    $disc = DB::table('disciplines')->find($discipline_id);
    
    return response()->json([
        'discipline_name' => $disc ? $disc->name : 'Дисциплина',
        'students' => $students->map(fn($s) => [
            'id' => $s->id, 
            'full_name' => $s->full_name, 
            'grade' => $grades->has($s->id) ? $grades[$s->id]->grade : null
        ])
    ]);
});

// API для Отчетов
Route::get('/api/stats/{discipline_id}', function ($discipline_id) {
    $q = DB::table('grades')->where('discipline_id', $discipline_id);
    $c5 = (clone $q)->where('grade', 5)->count(); 
    $c4 = (clone $q)->where('grade', 4)->count();
    $c3 = (clone $q)->where('grade', 3)->count(); 
    $c2 = (clone $q)->where('grade', 2)->count();
    return response()->json(['c5'=>$c5, 'c4'=>$c4, 'c3'=>$c3, 'c2'=>$c2, 'max'=>max($c5,$c4,$c3,$c2,1)]);
});

// НОВЫЙ API для получения посещаемости на конкретную дату
Route::get('/api/attendance/{date}', function ($date) {
    $students = DB::table('students')->where('group_id', 1)->get();
    $attendance = DB::table('attendance')->where('date', $date)->get()->keyBy('student_id');

    return response()->json([
        'students' => $students->map(fn($s) => [
            'id' => $s->id,
            'full_name' => $s->full_name,
            'status' => $attendance->has($s->id) ? $attendance[$s->id]->status : null
        ])
    ]);
});

Route::post('/save-grade', [GradeController::class, 'store'])->name('save.grade');
Route::post('/save-attendance', [AttendanceController::class, 'store'])->name('save.attendance');