<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsToMany, HasMany};

class Conversation extends Model
{
        use HasFactory;
  protected $fillable = ['title','type','created_by','center_id','group_id'];

    /* العلاقات */
    public function participants(): HasMany
    {
        return $this->hasMany(ConversationParticipant::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'conversation_participants')->withTimestamps();
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    // إظهار محادثات المستخدم فقط
    public function scopeForUser($q, $userId)
    {
        return $q->whereHas('participants', fn($p)=>$p->where('user_id',$userId));
    }

    /* هيلبرز مريحة */
    public function addParticipants(array $userIds): void
    {
        $this->users()->syncWithoutDetaching(array_unique($userIds));
    }
}
