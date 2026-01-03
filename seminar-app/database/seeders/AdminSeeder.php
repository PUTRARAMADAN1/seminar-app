<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Seminar',
            'email' => 'admin@seminar.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin'
        ]);
    }
}
