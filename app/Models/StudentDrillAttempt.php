<?php

 namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentDrillAttempt extends Model
{
    protected $fillable = ['drill_id','student_id','score_raw','score_max','duration_seconds','status'];

    public function items(){ return $this->hasMany(StudentDrillItem::class,'attempt_id'); }
    public function drill(){ return $this->belongsTo(Drill::class); }
    public function student(){ return $this->belongsTo(User::class,'student_id'); }
}
