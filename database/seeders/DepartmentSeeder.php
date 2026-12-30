<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Department::create([
            'name' => 'Human Resources',
            'is_active' => true,
        ]);

        \App\Models\Department::create([
            'name' => 'Finance',
            'is_active' => true,
        ]);

        \App\Models\Department::create([
            'name' => 'Marketing',
            'is_active' => true,
        ]);

        \App\Models\Department::create([
            'name' => 'Sales',
            'is_active' => true,
        ]);

        \App\Models\Department::create([
            'name' => 'IT',
            'is_active' => true,
        ]);
    }
}
