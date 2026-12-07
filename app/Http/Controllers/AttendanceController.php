<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|integer',
            'status' => 'required|string',
            'date' => 'nullable|date'
        ]);

        // Берем дату из запроса, если она есть. Иначе — сегодня.
        $date = $request->input('date', date('Y-m-d'));
        $disciplineId = 1; 

        $existing = DB::table('attendance')
            ->where('student_id', $request->student_id)
            ->where('discipline_id', $disciplineId)
            ->where('date', $date)
            ->first();

        if ($existing) {
            DB::table('attendance')
                ->where('id', $existing->id)
                ->update(['status' => $request->status]);
        } else {
            DB::table('attendance')->insert([
                'student_id' => $request->student_id,
                'discipline_id' => $disciplineId,
                'date' => $date,
                'status' => $request->status,
            ]);
        }

        return response()->json(['success' => true]);
    }
}