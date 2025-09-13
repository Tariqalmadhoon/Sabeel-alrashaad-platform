<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;


class NotificationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $list = Notification::where('user_id', $request->user()->id)
            ->latest()->paginate(20);
        return view('notifications.index', compact('list'));
    }

    public function markAsRead(Notification $notification, Request $request)
    {
        abort_unless($notification->user_id === $request->user()->id, 403);

        if (!$notification->read) {
            $notification->update(['read' => true]);
        }

        $unread = Notification::where('user_id', $request->user()->id)
            ->where('read', false)->count();

        // لو الطلب Ajax
        if ($request->wantsJson()) {
            return response()->json(['ok' => true, 'unread' => $unread, 'id' => $notification->id]);
        }

        return back();
    }

    public function markAllAsRead(Request $request)
    {
        Notification::where('user_id', $request->user()->id)
            ->where('read', false)->update(['read' => true]);

        $unread = 0;

        if ($request->wantsJson()) {
            return response()->json(['ok' => true, 'unread' => $unread]);
        }

        return back();
    }
}
