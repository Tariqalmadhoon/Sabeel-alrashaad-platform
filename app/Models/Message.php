<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo};

class Message extends Model
{
   protected $fillable=['conversation_id','user_id','body','attachment_path'];
    public function conversation(){ return $this->belongsTo(Conversation::class); }
    public function user(){ return $this->belongsTo(User::class); }
}
