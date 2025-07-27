<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Memorization extends Model
{
    protected $fillable = [
        'student_id', 'teacher_id', 'surah', 'from_verse', 'to_verse',
        'status', 'notes', 'date', 'evaluation'
    ];

    // علاقة الحفظ مع الطالب
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    // علاقة الحفظ مع المعلم
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }
}
