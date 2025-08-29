<?php

namespace App\Http\Controllers;
use App\Models\Active;


class ActiveController extends Controller
{
    public function index()
    {
        return view('pages.Active.index');
    }
    public function showview(string $slug)
    {
        $Active = Active::query()->where('slug', $slug)->first();
        
        return view('pages.Active.view', [
            'Active' => $Active
           
        ]);
    }
}
