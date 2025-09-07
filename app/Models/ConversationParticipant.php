<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo};

class ConversationParticipant extends Model
{
    protected $table = 'conversation_participants';

  protected $fillable=['conversation_id','user_id','last_read_at'];
    public function conversation(){ return $this->belongsTo(Conversation::class); }
    public function user(){ return $this->belongsTo(User::class); }
}
