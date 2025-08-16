<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamAnswer extends Model
{
    protected $fillable = ['exam_question_id', 'answer', 'is_correct'];

    public function question()
    {
        return $this->belongsTo(ExamQuestion::class, 'exam_question_id');
    }

    // ExamQuestion.php
    public function answers()
    {
        return $this->hasMany(ExamAnswer::class);
    }

}
