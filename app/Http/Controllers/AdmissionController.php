<?php

namespace App\Http\Controllers;
use App\Models\Infomation;


class AdmissionController extends Controller
{
    public function index()
    {
        return view('pages.admission.index');
    }
    public function view(string $slug)
    {
        $Infomation = Infomation::query()->where('slug', $slug)
        ->where('type','Tuyển sinh')
        ->first();
        
        return view('pages.admission.view', [
            'infomation' => $Infomation
        ]);
    }
}
