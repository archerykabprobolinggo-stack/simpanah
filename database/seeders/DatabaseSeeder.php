<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
       User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator',
                'email' => 'ferdicandraaditiyaa@gmail.com',
                'password' => '$2y$12$uUZaSpEGUBZcRoGU1uOJnu0xlS9BpRWuk5XRdu00wh0rJk4r5tTTi',
                'role' => 'admin',
                'status' => 'aktif',
            ]
        );
    }
}