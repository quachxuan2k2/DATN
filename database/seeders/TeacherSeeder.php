<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Teacher;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;
class TeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Teacher::create([
            'name' => 'Thầy Phan Mạnh Chung',
            'slug' => 'phan-manh-chung',
          
          
        ]);
        Teacher::create([
            'name' => 'Cô Nguyễn Thị Hiền',
            'slug' => 'nguyen-thi-hien',
           
          
        ]);Teacher::create([
            'name' => 'Cô Đặng Thị Huệ',
            'slug' => 'dang-thi-hue',
            
          
        ]);
        Teacher::create([
            'name' => 'Cô Ngô Thị Lan',
            'slug' => 'ngo-thi-lan',
            
        ]);
        Teacher::create([
            'name' => 'Thầy Nguyễn Hồng Quân',
            'slug' => 'nguyen-hong-quan',
            
        ]);
        Teacher::create([
            'name' => 'Thầy Nguyễn Đình Quyết',
            'slug' => 'nguyen-dinh-quyet',
            
        ]);
        Teacher::create([
            'name' => 'Cô Nguyễn Thị Thu Thủy',
            'slug' => 'nguyen-thi-thu-thuy',
            
        ]);
        Teacher::create([
            'name' => 'Cô Nguyễn Thị Hải Yến',
            'slug' => 'nguyen-thi-hai-yen',
            
        ]);
        Teacher::create([
            'name' => 'Thầy An Hồng Sơn',
            'slug' => 'an-hong-son',
            
        ]);
        Teacher::create([
            'name' => 'Cô Phạm Thị Thu Hiếu',
            'slug' => 'pham-thi-thu-hieu',
            
        ]);
        Teacher::create([
            'name' => 'Thầy Vũ Hùng Cường',
            'slug' => 'vu-hung-cuong',
            
        ]);
        Teacher::create([
            'name' => 'Cô Chu Thị Thanh Xuân',
            'slug' => 'chu-thi-thanh-xuan',
            
        ]);
        Teacher::create([
            'name' => 'Thầy Phạm Hồng Long',
            'slug' => 'pham-hong-long',
            
        ]);
        Teacher::create([
            'name' => 'Cô Nguyễn Hoàng Hà',
            'slug' => 'nguyen-hoang-ha',
            
        ]);
    }
}
