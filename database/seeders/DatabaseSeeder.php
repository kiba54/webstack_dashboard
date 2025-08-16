<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Course;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed some courses first
        $courses = Course::factory()->count(5)->create();

        // Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Tutor User
        User::create([
            'name' => 'Tutor User',
            'email' => 'tutor@example.com',
            'password' => Hash::make('password'),
            'role' => 'tutor',
        ]);

        // Marketer User
        User::create([
            'name' => 'Marketer User',
            'email' => 'marketer@example.com',
            'password' => Hash::make('password'),
            'role' => 'marketer',
            'referral_code' => strtoupper(Str::random(8)),
        ]);

        // Student User (linked to a random course)
        User::create([
            'name' => 'Student User',
            'email' => 'student@example.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'course_id' => $courses->random()->id,
        ]);

        // Seed multiple students with random courses
        User::factory(5)->create([
            'role' => 'student',
        ])->each(function ($student) use ($courses) {
            $student->update([
                'course_id' => $courses->random()->id,
            ]);
        });
    }
}
