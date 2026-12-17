<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin (Teacher role)
        User::firstOrCreate(
            ['email' => 'admin@chi.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('12345678'),
                'role' => 'teacher',
                'status' => 'active',
            ]
        );

        // Create Student
        User::firstOrCreate(
            ['email' => 'student@chi.com'],
            [
                'name' => 'Student User',
                'password' => Hash::make('12345678'),
                'role' => 'student',
                'status' => 'active',
            ]
        );
    }
}
