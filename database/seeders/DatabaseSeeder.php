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
    User::updateOrCreate(
        ['username' => 'admin'],
        [
            'name' => 'Administrator',
            'email' => 'ferdicandraaditiyaa@gmail.com',
            'password' => Hash::make('AdminSimpanah123!'),
            'role' => 'admin',
            'status' => 'aktif',
        ]
    );
}
}