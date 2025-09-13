<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppNotification extends Model
{
    // نستخدم نفس جدولك الحالي
    protected $table = 'notifications';

    protected $fillable = [
        'user_id', 'title', 'message', 'read', 'type', 'notifiable_id', 'notifiable_type'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function notifiable()
    {
        return $this->morphTo();
    }

    // سكوب لغير المقروء
    public function scopeUnread($q)
    {
        return $q->where('read', 0); // أو حسب عمودك
    }
}
