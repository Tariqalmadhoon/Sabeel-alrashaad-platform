<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Revision extends Model
{
    protected $fillable = [
        'student_id', 'teacher_id', 'surah', 'from_verse', 'to_verse',
        'notes', 'date', 'evaluation'
    ];

    // علاقة المراجعة مع الطالب
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    // علاقة المراجعة مع المعلم
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }
}
