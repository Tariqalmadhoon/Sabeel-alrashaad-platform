<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Models\User;

class Drill extends Model
{
    protected $fillable = [
        'title','skill_tag','type','duration_seconds','visibility','created_by','group_id'
    ];
    protected $casts = ['visibility'=>'array'];

    public function items(){ return $this->hasMany(DrillItem::class)->orderBy('order'); }
    public function creator(){ return $this->belongsTo(User::class,'created_by'); }
    public function group(){ return $this->belongsTo(Group::class); }

    // لو بدك تعرض "تم التسليم" في قائمة الطالب
    public function attempts(){ return $this->hasMany(StudentDrillAttempt::class); }

    // سكوب يفلتر التمارين حسب المستخدم
    public function scopeVisibleFor(Builder $q, User $user): Builder
    {
        if ($user->isStudent()) {
            $groupIds = $user->groupsAsStudent()->pluck('groups.id');
            return $q->whereIn('group_id', $groupIds);
        }
        if ($user->isTeacher()) {
            $groupId = $user->groupsAsTeacher()->value('id'); // معلم لديه مجموعة واحدة
            return $q->where('group_id', $groupId);
        }
        return $q;
    }
}
