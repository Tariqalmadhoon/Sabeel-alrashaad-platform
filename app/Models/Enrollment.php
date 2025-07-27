<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    use HasFactory;
    protected $fillable = [
    'student_id',
    'group_id',
    'enrollment_date',
    'status',

];

public function student()
{
    return $this->belongsTo(\App\Models\User::class, 'student_id');
}

public function group()
{
    return $this->belongsTo(\App\Models\Group::class, 'group_id');
}



}
