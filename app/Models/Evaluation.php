<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    protected $fillable = [
        'student_id', 'teacher_id', 'type', 'tajweed', 'memorization',
        'revision', 'attendance', 'notes', 'date'
    ];

    // علاقة التقييم مع الطالب
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    // علاقة التقييم مع المعلم
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    // حساب المعدل العام للتقييم
    public function getOverallScoreAttribute()
    {
        return ($this->tajweed + $this->memorization + $this->revision + $this->attendance) / 4;
    }
}
