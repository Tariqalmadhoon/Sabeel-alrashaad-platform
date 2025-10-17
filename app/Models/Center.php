<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Center extends Model
{
        use HasFactory;
    protected $fillable = [
        'name', 'location', 'description', 'contact_phone', 'contact_email',
        'opening_time', 'closing_time' , 'supervisor_id' ,'user_id'
    ];

    // علاقة المركز مع المجموعات
    public function groups()
    {
        return $this->hasMany(Group::class, 'center_id', 'id');
    }

    public function supervisor()
    {
    return $this->belongsTo(User::class, 'supervisor_id')->where('role', 'supervisor');
    }



    public function user()
{
    return $this->belongsTo(User::class);
}


}
