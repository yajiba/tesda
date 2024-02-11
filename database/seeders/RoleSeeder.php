<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create roles and store them in the database
        Role::create(['name' => 'admin', 'description' => 'Administrator']);
        Role::create(['name' => 'registrar', 'description' => 'Registrar']);
        Role::create(['name' => 'instructor', 'description' => 'Instructor']);
        Role::create(['name' => 'student', 'description' => 'Student']);
        Role::create(['name' => 'trainer', 'description' => 'Trainer']);
        Role::create(['name' => 'assessor', 'description' => 'Assestment Office']);
      
   
    }
}
