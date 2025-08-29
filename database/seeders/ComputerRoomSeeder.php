<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ComputerRoom;
use App\Models\Computer;
use Illuminate\Database\Seeder;

class ComputerRoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Tạo các phòng máy
        $rooms = [
            ['name' => 'phòng máy 1',  'author_id' => 1],
            ['name' => 'phòng máy 2',  'author_id' => 1],
            ['name' => 'phòng máy 3',  'author_id' => 1],
            ['name' => 'phòng máy 4',  'author_id' => 1],
            ['name' => 'phòng máy 5',  'author_id' => 1],
            ['name' => 'phòng máy 6',  'author_id' => 1],
        ];
        // Chèn các phòng máy vào bảng
        foreach ($rooms as $room) {
            ComputerRoom::create($room);
        }
       
    }
}
