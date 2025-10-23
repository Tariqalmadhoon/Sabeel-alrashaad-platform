<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ChannelRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'teacher_id','group_id','conversation_id','type','status','note','admin_decision_note'
    ];

    public function teacher()      { return $this->belongsTo(User::class, 'teacher_id'); }
    public function group()        { return $this->belongsTo(Group::class); }
    public function conversation() { return $this->belongsTo(Conversation::class); }
    public function items()        { return $this->hasMany(ChannelRequestItem::class); }
}
