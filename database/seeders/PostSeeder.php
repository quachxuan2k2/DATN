<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // for($i = 0; $i < 7; $i++) {
        //     Post::create([
        //         'title' => 'Tin tuc ' . $i,
        //         'slug' => 'tin-tuc-so' .$i,
        //         'description' => 'Tin tức số ' . $i,
        //         'content' => 'Tin tức số ' . $i,
        //         'view' => 0,
        //         'is_pinned' => 1,
        //         'author_id' => 1,
        //     ]);
        // }
    }
}
