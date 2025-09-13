<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\ConversationParticipant;


// إشعارات المستخدم القياسية:
Broadcast::channel('conversation.{conversationId}', function ($user, $conversationId) {
    return \App\Models\ConversationParticipant::where('conversation_id',$conversationId)
        ->where('user_id',$user->id)->exists();
});
Broadcast::channel('App.Models.User.{id}', fn($user,$id)=>(int)$user->id===(int)$id);

Broadcast::channel('user.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});
