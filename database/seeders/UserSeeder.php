<?php

namespace Database\Seeders;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Tutor User',
            'email' => 'tutor@example.com',
            'password' => Hash::make('password'),
            'role' => 'tutor',
        ]);

        User::create([
            'name' => 'Marketer User',
            'email' => 'marketer@example.com',
            'password' => Hash::make('password'),
            'role' => 'marketer',
            'referral_code' => strtoupper(Str::random(8)),
        ]);

        User::create([
            'name' => 'Student User',
            'email' => 'student@example.com',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);

        // Optionally, generate many students
        User::factory()->count(10)->create([
            'role' => 'student',
        ]);
    }
}
