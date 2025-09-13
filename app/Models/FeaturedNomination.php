<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeaturedNomination extends Model
{
    use HasFactory;
    protected $fillable = [
        'teacher_id',
        'student_id',
        'group_id',
        'center_id',
        'month',
        'year',
        'status',
        'published_at'
    ];
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
    public function group()
    {
        return $this->belongsTo(Group::class);
    }
    public function center()
    {
        return $this->belongsTo(Center::class);
    }

   
}
