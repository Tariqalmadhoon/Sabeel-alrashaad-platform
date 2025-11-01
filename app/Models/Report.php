<?php

 namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'teacher_id','supervisor_id','center_id','group_id',
        'type','period_start','period_end','title','body',
        'status','submitted_at','reviewed_at','review_notes'
    ];

    protected $casts = [
        'period_start' => 'date',
        'period_end'   => 'date',
        'submitted_at' => 'datetime',
        'reviewed_at'  => 'datetime',
    ];

    public function teacher(){ return $this->belongsTo(User::class, 'teacher_id'); }
    public function supervisor(){ return $this->belongsTo(User::class, 'supervisor_id'); }
    public function center(){ return $this->belongsTo(Center::class); }
    public function group(){ return $this->belongsTo(Group::class); }

    
}
