<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GroupController extends Controller
{
    public function index()
    {
        // Берем все группы из базы
        $groups = DB::table('groups')->get();

        // Передаем их в шаблон index.blade.php
        return view('index', compact('groups'));
    }
}