<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ChannelRequestItem extends Model
{
    use HasFactory;

    protected $fillable = ['channel_request_id','student_id','status','reason'];

    public function request() { return $this->belongsTo(ChannelRequest::class, 'channel_request_id'); }
    public function student() { return $this->belongsTo(User::class, 'student_id'); }
}
