<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentExamResult extends Model
{
    protected $fillable = ['student_id', 'exam_id', 'score', 'total'];
}
