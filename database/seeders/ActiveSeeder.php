<?php

namespace Database\Seeders;
use App\Models\Active;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;
class ActiveSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Active::create([
            'title' => 'Hoạt động 1',
            'slug' => 'hoat-dong1',
            'content' => '',
            'author_id' => 1,
            'from_date' => Carbon::now()->format('Y-m-d'),
            'to_date' => Carbon::now()->addDays(5)->format('Y-m-d'),
        ]);
        Active::create([
            'title' => 'Hoạt động 2',
            'slug' => 'hoat-dong2',
            'content' => '',
            'author_id' => 1,
            'from_date' => Carbon::now()->format('Y-m-d'),
            'to_date' => Carbon::now()->addDays(5)->format('Y-m-d'),
        ]);
        Active::create([
            'title' => 'Hoạt động 3',
            'slug' => 'hoat-dong3',
            'content' => '',
            'author_id' => 1,
            'from_date' => Carbon::now()->format('Y-m-d'),
            'to_date' => Carbon::now()->addDays(5)->format('Y-m-d'),
        ]);
        Active::create([
            'title' => 'Hoạt động 4',
            'slug' => 'hoat-dong4',
            'content' => '',
            'author_id' => 1,
            'from_date' => Carbon::now()->format('Y-m-d'),
            'to_date' => Carbon::now()->addDays(5)->format('Y-m-d'),
        ]);
    }
}
