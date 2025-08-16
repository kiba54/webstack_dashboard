<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    protected $fillable = ['material_id', 'title'];

    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function questions()
    {
        return $this->hasMany(ExamQuestion::class);
    }
 
    public function scores()
    {
        return $this->hasMany(StudentExamScore::class);
    }
    


}

