<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permission;
use App\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Permission::factory()->create(['slug' => ' 0', 'name' => 'Tạo phòng máy']);
        Permission::factory()->create(['slug' => ' 1', 'name' => 'Xóa phòng máy']);
        Permission::factory()->create(['slug' => ' 2', 'name' => 'Sửa phòng máy']);
        Permission::factory()->create(['slug' => ' 3', 'name' => 'Tạo máy tính']);
        Permission::factory()->create(['slug' => ' 4', 'name' => 'Sửa máy tính']);
        Permission::factory()->create(['slug' => ' 5', 'name' => 'Xóa máy tính']);
        Permission::factory()->create(['slug' => ' 6', 'name' => 'Tạo trạng thái máy tính']);
        Permission::factory()->create(['slug' => ' 7', 'name' => 'Tạo trạng thái phòng máy']);
        // Permission::factory()->create(['slug' => ' 7', 'name' => 'Sửa trạng thái máy tính']);
        // Permission::factory()->create(['slug' => '8 ', 'name' => 'Xóa trạng thái máy tính']);       
        // Give all permission to admin
        $role = Role::where('slug', '=', 'admin')->first();
        $role->givePermissionsTo(Permission::all()->pluck('id')->toArray());
    }
}
