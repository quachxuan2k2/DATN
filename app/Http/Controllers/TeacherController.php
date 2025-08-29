<?php

namespace App\Http\Controllers;

use App\Models\Teacher;


class TeacherController extends Controller
{
    public function index()
    {
        return view('pages.teacher.list');
    }
    public function showview(string $slug)
    {
        $Teacher = Teacher::with('position')->where('slug', $slug)->first();

        return view('pages.teacher.index', [
            'Teacher' => $Teacher
        ]);
    }
}
