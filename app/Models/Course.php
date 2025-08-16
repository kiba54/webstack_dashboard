<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'duration', 'price'];

// A course has many users (students and tutors)
public function users()
{
    return $this->hasMany(User::class, 'course_id');
}

// Get only tutors of this course
public function tutors()
{
    return $this->hasMany(User::class, 'course_id')->where('role', 'tutor');
}

// Get only students of this course
public function students()
{
    return $this->hasMany(User::class, 'course_id')->where('role', 'student');
}

// A course has many materials
public function materials()
{
    return $this->hasMany(Material::class);
}

// A course has many exams
public function exams()
{
    return $this->hasMany(Exam::class);
}

}

