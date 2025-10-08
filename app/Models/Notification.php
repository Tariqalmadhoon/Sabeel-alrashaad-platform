<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    // protected $fillable = [
    //     'user_id', 'title', 'message', 'read', 'type', 'notifiable_id', 'notifiable_type'
    // ];

       protected $guarded = [];
           protected $casts = [
        'read' => 'boolean',
    ];

    // علاقة الإشعار مع المستخدم
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // علاقة Polymorphic مع النماذج المختلفة
    public function notifiable()
    {
        return $this->morphTo();
    }
}
