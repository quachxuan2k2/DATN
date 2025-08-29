<?php

namespace Database\Seeders;

use App\Models\Menu\Menu;
use App\Models\Menu\MenuItem;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Menu::create([
            'id' => 2,
            'slug' => 'footer-menu',
            'name' => 'Footer menu',
        ]);

        $menu = Menu::create([
            'id' => 1,
            'slug' => 'main-menu',
            'name' => 'Main menu',
        ]);

        $sort = 0;

         MenuItem::create([
            'label' => 'Kế hoạch',
            'link' => '/ke-hoach',
            'menu_id' => $menu->id,
            'sort' => $sort++,
        ]);
        MenuItem::create([
            'label' => 'Tuyển sinh',
            'link' => '/tuyen-sinh',
            'menu_id' => $menu->id,
            'sort' => $sort++,
        ]);
        MenuItem::create([
            'label' => 'Tin tức',
            'link' => '/tin-tuc',
            'menu_id' => $menu->id,
            'sort' => $sort++,
        ]);

        MenuItem::create([
            'label' => 'Sinh viên',
            'link' => '/sinh-vien',
            'menu_id' => $menu->id,
            'sort' => $sort++,
        ]);

        MenuItem::create([
            'label' => 'Giảng viên',
            'link' => '/giang-vien',
            'menu_id' => $menu->id,
            'sort' => $sort++,
        ]);
        MenuItem::create([
            'label' => 'Cựu sinh viên',
            'link' => '/cuu-sinh-vien',
            'menu_id' => $menu->id,
            'sort' => $sort++,
        ]);  
        MenuItem::create([
            'label' => 'Thư viện ảnh',
            'link' => '/thu-vien-anh',
            'menu_id' => $menu->id,
            'sort' => $sort++,
        ]);

    }
}
