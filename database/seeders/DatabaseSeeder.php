<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

// use App\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();
        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $adminGroup = Role::factory()->create([
            'name' => 'Admin',
            'slug' => 'admin',
        ]);

        $writerGroup = Role::factory()->create([
            'name' => 'Writer',
            'slug' => 'writer',
        ]);
        $viewerGroup = Role::factory()->create([
            'name' => 'viewer',
            'slug' => 'viewer',
        ]);


        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@gmail.vn',
            'password' => Hash::make('admin'),
            'remember_token' => null,
            'role_id' => $adminGroup->id,
        ]);

        User::factory()->create([
            'name' => 'Writer',
            'email' => 'writer@gmail.vn',
            'password' => Hash::make('writer'),
            'remember_token' => null,
            'role_id' => $writerGroup->id,
        ]);
        User::factory()->create([
            'name' => 'viewer',
            'email' => 'viewer@gmail.vn',
            'password' => Hash::make('viewer'),
            'remember_token' => null,
            'role_id' => $viewerGroup->id,
        ]);

        $this->call([
            MenuSeeder::class
        ]);

        $this->call([
            PermissionSeeder::class
        ]);
        $this->call([
            ComputerRoomSeeder::class
        ]);
        $this->call([
            ComputerSeeder::class
        ]);
        $this->call([
            PlanSeeder::class
        ]);
        
        $this->call([
            ActiveSeeder::class
        ]);
    
       
        $this->call([
            TeacherSeeder::class
        ]);
        
      
    }
}
