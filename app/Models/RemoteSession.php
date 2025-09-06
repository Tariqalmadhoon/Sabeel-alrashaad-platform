<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RemoteSession extends Model
{
    use HasFactory;
    protected $fillable = [
        'teacher_id',
        'title',
        'start_time',
        'duration',
        'meeting_id',
        'start_url',
        'join_url',
        'meta'
    ];
    protected $casts = [
        'start_time' => 'datetime',
        'meta' => 'array',
    ];
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id','id');
    }

}
