<?php

namespace App\Http\Controllers;
use App\Models\Alumni;
use App\Models\Infomation;

class AlumniController extends Controller
{
    public function index()
    {
        return view('pages.alumni.index');
    }
    public function showview(string $slug)
    {
        $Infomation = Infomation::query()->where('slug', $slug)->first();
        
        return view('pages.alumni.view', [
            'infomation' => $Infomation           
        ]);
    }
}
