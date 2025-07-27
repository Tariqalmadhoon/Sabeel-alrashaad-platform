<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'student_id', 'group_id', 'date', 'status', 'notes'
    ];

    // علاقة الحضور مع الطالب
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    // علاقة الحضور مع المجموعة
    public function group()
    {
        return $this->belongsTo(Group::class);
    }
}
