<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Group extends Model
{
     use HasFactory;

    protected $fillable = [
        'name', 'center_id', 'teacher_id', 'level', 'start_time', 'end_time', 'days'
    ];

    // علاقة المجموعة مع المركز
    public function center()
    {
        return $this->belongsTo(Center::class);
    }


    // علاقة المجموعة مع المعلم
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id', 'id');
    }

    // علاقة المجموعة مع الطلاب
    public function students()
    {
        return $this->belongsToMany(User::class, 'enrollments', 'group_id', 'student_id')
            ->withPivot('enrollment_date', 'status')
            ->withTimestamps();
    }

    // علاقة المجموعة مع الحضور
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }


    public function conversation()
{
    return $this->belongsTo(\App\Models\Conversation::class, 'conversation_id');
}

    // App\Models\Group

}
