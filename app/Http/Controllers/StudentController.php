<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    public function index()
    {
        // Берем всех студентов из базы вместе с названиями их групп
        $students = DB::table('students')
            ->join('groups', 'students.group_id', '=', 'groups.id')
            ->select('students.*', 'groups.name as group_name')
            ->get();

        // Передаем их в твой шаблон index.blade.php
        return view('index', compact('students'));
    }
}