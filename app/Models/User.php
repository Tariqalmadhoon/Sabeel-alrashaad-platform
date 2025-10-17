<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\{BelongsToMany, HasMany};
use Illuminate\Database\Eloquent\Factories\HasFactory;



// class User extends Authenticatable implements MustVerifyEmail
class User extends Authenticatable

{
    use HasFactory,Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'phone', 'birth_date', 'address', 'gender' ,'center_id' ,'identity_number'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    // // علاقة المعلم مع المجموعات
    // public function teachingGroups()
    // {
    //     return $this->hasMany(Group::class, 'teacher_id');
    // }

// علاقة المشرف مع المركز المشرف عليه (One to One)
public function center()
{
    return $this->hasOne(Center::class, 'supervisor_id');
}

    // علاقة الطالب مع الحفظ
    public function memorizations()
    {
        return $this->hasMany(Memorization::class, 'student_id');
    }

    // علاقة المعلم مع الحفظ الذي قام بتسجيله
    public function teacherMemorizations()
    {
        return $this->hasMany(Memorization::class, 'teacher_id');
    }

    // علاقة الطالب مع المراجعات
    public function revisions()
    {
        return $this->hasMany(Revision::class, 'student_id');
    }

    // علاقة المعلم مع المراجعات التي قام بتسجيلها
    public function teacherRevisions()
    {
        return $this->hasMany(Revision::class, 'teacher_id');
    }

    // علاقة الطالب مع الحضور
    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'student_id');
    }

    // علاقة المستخدم مع الإشعارات
    public function appNotifications()
{
    return $this->hasMany(AppNotification::class, 'user_id');
}

public function unreadAppNotifications()
{
    return $this->appNotifications()->where('read', 0);
}


    // علاقة الطالب مع التقييمات
    public function evaluations()
    {
        return $this->hasMany(Evaluation::class, 'student_id');
    }

    // علاقة المعلم مع التقييمات التي قام بها
    public function teacherEvaluations()
    {
        return $this->hasMany(Evaluation::class, 'teacher_id');
    }

    // تحديد ما إذا كان المستخدم مشرفًا
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    // تحديد ما إذا كان المستخدم مشرف مركز
    public function isSupervisor()
    {
        return $this->role === 'supervisor';
    }

    // تحديد ما إذا كان المستخدم محفظًا
    public function isTeacher()
    {
        return $this->role === 'teacher';
    }

    // تحديد ما إذا كان المستخدم طالبًا
    public function isStudent()
    {
        return $this->role === 'student';
    }


    public function enrollments()
{
    return $this->hasMany(\App\Models\Enrollment::class, 'student_id');
}


    public function groups() {
        return $this->belongsToMany(Group::class, 'enrollments','student_id','group_id');
    }



public function groupsAsTeacher()
{
    return $this->hasMany(Group::class, 'teacher_id');
}

public function groupsAsStudent()
{
    return $this->belongsToMany(Group::class, 'enrollments', 'student_id', 'group_id');
}

public function group() {
    return $this->hasOne(Group::class, 'teacher_id');
}





public function centerGroups()
{
    return $this->hasMany(Group::class, 'center_id', 'center_id');
}




 function image() {
        return $this->morphOne(Image::class, 'imageable');
}

public function profileImage()
{
    return $this->morphOne(Image::class, 'imageable')->where('type', 'profile');
}





   public function conversations(): BelongsToMany
    {
        return $this->belongsToMany(Conversation::class, 'conversation_participants')
                    ->withTimestamps();
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }
}
