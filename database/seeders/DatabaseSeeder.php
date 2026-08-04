<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Admin::create([
            'name' => 'Super Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('123456'),
            'role' => 'super_admin',
        ]);

        Admin::create([
            'name' => 'Staff',
            'email' => 'staff@example.com',
            'password' => bcrypt('123456'),
            'role' => 'staff',
        ]);
    }
}
