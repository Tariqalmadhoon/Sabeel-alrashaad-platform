<?php

namespace App\Http\Controllers\Chat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Conversation;
use Illuminate\Support\Facades\Log;
use Illuminate\Broadcasting\BroadcastException;

class MessageController extends Controller
{
    public function store(Request $r, Conversation $conversation)
    {
        $this->authorize('sendMessage', $conversation);

        // ملاحظة: لو بتحب تجبر وجود نص أو مرفق على الأقل، فعّل التحقق أدناه
        $data = $r->validate([
            'body'       => 'nullable|string|max:5000',
            'attachment' => 'nullable|file|max:5120',
        ]);

        // إن أردت ضمان واحد منهما موجود:
        if (empty($data['body']) && !$r->hasFile('attachment')) {
            return back()->withErrors(['body' => 'يرجى كتابة رسالة أو إرفاق ملف.'])->withInput();
        }

        $path = $r->hasFile('attachment')
            ? $r->file('attachment')->store('attachments', 'public')
            : null;

        $msg = $conversation->messages()->create([
            'user_id'         => auth()->id(),
            'body'            => $data['body'] ?? null,
            'attachment_path' => $path,
        ]);

        // 🔐 مهم: لا تسمح لفشل Pusher أن يطيّر الطلب
        // لو MessageSent implements ShouldQueue, المحاولة الفاشلة ستعاد تلقائيًا من الـqueue
        rescue(function () use ($msg) {
            broadcast(new \App\Events\MessageSent($msg))->toOthers();
        }, function ($e) {
            if ($e instanceof BroadcastException) {
                Log::warning('Broadcast failed (likely offline): '.$e->getMessage());
            } else {
                Log::warning('Broadcast failed: '.($e->getMessage() ?? get_class($e)));
            }
        }, report: false);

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
