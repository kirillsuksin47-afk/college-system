<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GradeController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|integer',
            'grade' => 'required|integer|min:2|max:5',
            'discipline_id' => 'required|integer'
        ]);

        // Добавляем поле date, так как оно обязательно в вашей БД
        DB::table('grades')->updateOrInsert(
            [
                'student_id' => $request->student_id,
                'discipline_id' => $request->discipline_id,
            ],
            [
                'grade' => $request->grade,
                'date' => now(), // <--- ДОБАВЛЕНО
                'updated_at' => now(),
                'created_at' => now()
            ]
        );

        return response()->json(['success' => true]);
    }
}