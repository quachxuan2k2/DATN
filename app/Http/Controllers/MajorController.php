<?php

namespace App\Http\Controllers;

use App\Models\Infomation;

class MajorController extends Controller
{
    public function index()
    {
        return view('pages.major.index');
    }

    public function show(string $slug)
    {
        $infomation = Infomation::query()
            ->where('slug', $slug)
            ->where('type', 'Chuyên ngành')
            ->first();            
        return view('pages.major.view', [
            'infomation' => $infomation,
        ]);
    }
}
