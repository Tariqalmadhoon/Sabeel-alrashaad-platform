<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Builder;


use Illuminate\Database\Eloquent\Model;

class Memorization extends Model
{
    protected $fillable = [
        'student_id', 'teacher_id', 'surah', 'from_verse', 'to_verse',
        'status', 'notes', 'date', 'evaluation'
    ];




    public const EVALUATION_LABELS = [
        'excellent' => 'ممتاز',
        'verygood'  => 'جيد جدًا',
        'good'      => 'جيد',
        'acceptable'=> 'مقبول',
        'weak'      => 'ضعيف',
    ];




      // Accessor لعرض النص العربي
    public function getEvaluationLabelAttribute(): string
    {
        return self::EVALUATION_LABELS[$this->evaluation] ?? $this->evaluation;
    }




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




        public function scopeForSupervisor(Builder $q, int $supervisorId): Builder
    {
        return $q->where(function ($w) use ($supervisorId) {
            // عبر الطالب المسجّل في جروبات مركز يشرف عليه هذا المشرف
            $w->whereHas('student.groupsAsStudent.center', function ($c) use ($supervisorId) {
                $c->where('supervisor_id', $supervisorId);
            })
            // أو عبر المعلّم الذي يدرّس في جروبات هذا المركز
            ->orWhereHas('teacher.groupsAsTeacher.center', function ($c) use ($supervisorId) {
                $c->where('supervisor_id', $supervisorId);
            });
        });
    }

}
