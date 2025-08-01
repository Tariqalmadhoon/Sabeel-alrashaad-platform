<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Center extends Model
{
    protected $fillable = [
        'name', 'location', 'description', 'contact_phone', 'contact_email',
<<<<<<< HEAD
        'opening_time', 'closing_time' , 'supervisor_id'
=======
        'opening_time', 'closing_time','user_id'
>>>>>>> 814834d1f4d878db205d15320bda6b622a6aab95
    ];

    // علاقة المركز مع المجموعات
    public function groups()
    {
        return $this->hasMany(Group::class);
    }

    public function supervisor()
    {
    return $this->belongsTo(User::class, 'supervisor_id')->where('role', 'supervisor');
    }

    // علاقة المركز مع المشرفين
    public function supervisors()
    {
        return $this->belongsToMany(User::class, 'center_supervisor', 'center_id', 'user_id')
            ->where('role', 'supervisor');
    }

    
}
