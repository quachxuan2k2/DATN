<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Plan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;
class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Plan::create([
            'title' => 'Kế hoạch 1',
            'slug' => 'ke-hoach1',
            'content' => '',
            'author_id' => 1,
            'from_date' => Carbon::now()->format('Y-m-d'),
            'to_date' => Carbon::now()->addDays(5)->format('Y-m-d'),
        ]);
        Plan::create([
            'title' => 'Kế hoạch 2',
            'slug' => 'ke-hoach2',
            'content' => '',
            'author_id' => 1,
            'from_date' => Carbon::now()->format('Y-m-d'),
            'to_date' => Carbon::now()->addDays(5)->format('Y-m-d'),
        ]);
    }
}
