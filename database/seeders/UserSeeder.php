<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create(['name' => 'John Doe', 'email' => 'john@masdepan.my.id', 'password' => bcrypt('password'), 'role' => 'user', 'status' => 'active']);
        User::create(['name' => 'Administrator', 'email' => 'admin@masdepan.my.id', 'password' => bcrypt('password'), 'role' => 'admin', 'status' => 'active']);
        User::create(['name' => 'Staff', 'email' => 'staff@masdepan.my.id', 'password' => bcrypt('password'), 'role' => 'staff', 'status' => 'active']);
        User::create(['name' => 'Customer', 'email' => 'john@example.com', 'password' => bcrypt('password'), 'role' => 'user', 'status' => 'verify']);
    }
}
