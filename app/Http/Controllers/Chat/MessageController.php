<?php

namespace App\Http\Controllers\Chat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\MessageRead;


class MessageController extends Controller
{
    public function store(Request $r, Conversation $conversation)
    {
        $this->authorize('sendMessage', $conversation);

        $data = $r->validate([
            'body'       => 'nullable|string|max:5000',
            'attachment' => 'nullable|file|max:5120',
        ]);

        $path = $r->hasFile('attachment')
            ? $r->file('attachment')->store('attachments', 'public')
            : null;

        $msg = $conversation->messages()->create([
            'user_id'        => auth()->id(),
            'body'           => $data['body'] ?? null,
            'attachment_path'=> $path,
        ]);

        broadcast(new \App\Events\MessageSent($msg))->toOthers();

        return back();
    }

    public function markRead(Conversation $conversation)
    {
        $this->authorize('view', $conversation);

        $conversation->participants()
            ->where('user_id', auth()->id())
            ->update(['last_read_at' => now()]);

        return response()->noContent();
    }
}
