<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ComputerRoom;
use App\Models\Computer;
use Illuminate\Database\Seeder;

class ComputerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Tạo các phòng máy
        for ($i=1;$i<=6;$i++) {
            for ($m = 1; $m <= 32; $m++) {
                $slug = 'may' . $i . '_' . $m; // Đảm bảo slug duy nhất cho mỗi máy
                // Tạo máy tính
                Computer::create([
                    'name' => 'Máy ' . $m,
                    'slug' => $slug,
                    'cpu' => '',
                    'main' => '',
                    'ram' => '',
                    'ssd' => 'Tốt',
                    'vga' => 1,
                    'room_id' => $i, // Sử dụng id của phòng
                    'author_id' => 1,
                ]);
            }
        }
       
    }
}
