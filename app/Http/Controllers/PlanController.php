<?php

namespace App\Http\Controllers;
use App\Models\Plan;


class PlanController extends Controller
{
    public function index()
    {
        return view('pages.plan.index');
    }
    public function showview(string $slug)
    {
        $Plan = Plan::query()->where('slug', $slug)->first();
        
        return view('pages.plan.view', [
            'Plan' => $Plan
           
        ]);
    }
}
