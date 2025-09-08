<?php

 namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentDrillItem extends Model
{
    protected $fillable = ['attempt_id','drill_item_id','answer_payload','score','score_max','teacher_notes','review_status'];
    protected $casts = ['answer_payload'=>'array'];

    public function attempt(){ return $this->belongsTo(StudentDrillAttempt::class, 'attempt_id'); }
    public function drillItem(){ return $this->belongsTo(DrillItem::class); }
}
