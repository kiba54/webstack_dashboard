<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // ✅ Correct import
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 
        'email', 
        'password', 
        'role', 
        'referral_code', 
        'referred_by',
        'course_id',
        'payment_proof', 
    ];
    

    protected static function booted()
    {
        static::creating(function ($user) {
            if ($user->role === 'marketer') {
                $user->referral_code = strtoupper(Str::random(8));
            }
        });
    }
    


    public function examScores()
    {
        return $this->hasMany(StudentExamScore::class);
    }

    public function courseCompletion()
    {
        return $this->hasOne(CourseCompletion::class);
    }

   
    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }


   // Users that this marketer referred
   public function referrals()
   {
       return $this->hasMany(User::class, 'referred_by', 'referral_code');
   }
   
   public function referredBy()
   {
       return $this->belongsTo(User::class, 'referred_by', 'referral_code');
   }
   

}


