<?php

namespace App\Http\Controllers\Chat;

use App\Http\Controllers\Controller;
use App\Models\Conversation;

class ConversationController extends Controller
{
    // public function index()
    // {
    //     $convs = Conversation::forUser(auth()->id())
    //         ->with(['participants.user:id,name', 'messages' => fn($q) => $q->latest()->limit(1)])
    //         ->latest()->get();

    //     return view('chat.index', compact('convs'));
    // }



    public function index()
{
    $convs = Conversation::forUser(auth()->id())
        ->with(['participants.user:id,name', 'messages' => fn($q) => $q->latest()->limit(1)])
        ->latest()->get();

    // التوجيه بناءً على دور المستخدم
    if (auth()->user()->role == 'teacher') {
        return view('chat.teacher.index', compact('convs'));
    } elseif (auth()->user()->role == 'student') {
        return view('chat.student.index', compact('convs'));
    }
     elseif (auth()->user()->role == 'admin') {
        return view('chat.admin.index', compact('convs'));
    }
    elseif (auth()->user()->role == 'supervisor') {
        return view('chat.supervisor.index', compact('convs'));
    }

    // إذا لم يكن لدى المستخدم دور معين (مثال إذا كان ليس معلمًا أو طالبًا)
    abort(403, 'Unauthorized access');
}

    // public function show(Conversation $conversation)
    // {
    //     $this->authorize('view', $conversation);
    //     $conversation->load(['participants.user:id,name','messages.user:id,name']);
    //     return view('chat.show', compact('conversation'));
    // }


    public function show(Conversation $conversation)
{
    $this->authorize('view', $conversation);
    $conversation->load(['participants.user:id,name','messages.user:id,name']);

    // التوجيه بناءً على دور المستخدم
    if (auth()->user()->role == 'teacher') {
        return view('chat.teacher.show', compact('conversation'));
    } elseif (auth()->user()->role == 'student') {
        return view('chat.student.show', compact('conversation'));
    }
     elseif (auth()->user()->role == 'admin') {
        return view('chat.admin.show', compact('conversation'));
    }
     elseif (auth()->user()->role == 'supervisor') {
        return view('chat.supervisor.show', compact('conversation'));
    }

    // إذا لم يكن لدى المستخدم دور معين
    abort(403, 'Unauthorized access');
}

}
