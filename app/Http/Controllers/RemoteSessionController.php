<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\RemoteSession;
use MacsiDigital\Zoom\Facades\Zoom;
use App\Http\Controllers\Controller;

class RemoteSessionController extends Controller
{
    public function index(Request $request)
    {
        $u = $request->user();

            $sessions = RemoteSession::where('teacher_id', $u->id)
                ->latest()->paginate(20);


        return view('remote_sessions.index', compact('sessions'));
    }
    public function create()
    {

        return view('remote_sessions.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'title'      => ['required', 'string', 'max:190'],
            'start_time' => ['required', 'date'],
            'duration'   => ['required', 'integer', 'min:15'],
        ]);

        $user = $request->user();

        try {

            $zoomUser = Zoom::user()->find('me');

            $meeting = $zoomUser->meetings()->create([
                'topic'      => $request->title,
                'type'       => 2,
                'start_time' => Carbon::parse($request->start_time)->toIso8601String(),
                'duration'   => (int) $request->duration,
                'timezone'   => config('app.timezone', 'Asia/Gaza'),
                'settings'   => [
                    'host_video'        => true,
                    'participant_video' => true,
                    'waiting_room'      => true,
                    'mute_upon_entry'   => true,
                    'join_before_host'  => false,
                ],
            ]);

            // 2) حفظ في قاعدة البيانات
            RemoteSession::create([
                'teacher_id' => $user->id,
                'title'      => $request->title,
                'start_time' => $request->start_time,
                'duration'   => $request->duration,
                'meeting_id' => $meeting->id,
                'start_url'  => $meeting->start_url, // للمعلم
                'join_url'   => $meeting->join_url,  // للطلاب
                'meta'       => $meeting->toArray(),
            ]);

            return redirect()->route('teacher.remote-sessions.index')
                ->with('success', 'تم إنشاء الحصة وإصدار روابط الزووم.');
        } catch (\Throwable $e) {

            // في حال فشل إنشاء الاجتماع
            return redirect()->back()->withErrors(['zoom' => 'فشل إنشاء اجتماع زوم: ' . $e->getMessage()]);
        }
    }
    public function edit($id)
    {
        $session = RemoteSession::findOrFail($id);



        return view('remote_sessions.edit', compact('session'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'title'      => ['required', 'string', 'max:190'],
            'start_time' => ['required', 'date'],
            'duration'   => ['required', 'integer', 'min:15'],
        ]);
        $session = RemoteSession::findOrFail($id);
         try {
        if ($session->meeting_id) {
            $zoomMeeting = Zoom::meeting()->find($session->meeting_id);
            $zoomMeeting->update([
                'topic'      => $request->title,
                'start_time' => Carbon::parse($request->start_time)->toIso8601String(),
                'duration'   => (int) $request->duration,
                'timezone'   => config('app.timezone', 'Asia/Gaza'),

            ]);

        }
    } catch (\Throwable $e) {
        return redirect()->back()->withErrors(['zoom' => 'فشل تحديث اجتماع زوم: ' . $e->getMessage()]);
    }

    $session->update([
        'title'      => $request->title,
        'start_time' => $request->start_time,
        'duration'   => $request->duration,
    ]);

    return redirect()
        ->route('teacher.remote-sessions.index')
        ->with('success', 'تم تحديث الحصة بنجاح.');


    }
    public function destroy($id)
    {
        $session = RemoteSession::findOrFail($id);


     if (!empty($session->meeting_id)) {
        try {
            $meeting = Zoom::meeting()->find($session->meeting_id);
            if ($meeting) {
                $meeting->delete();
            }
        } catch (\Throwable $e) {
            return redirect()->back()->withErrors(['zoom' => 'فشل حذف اجتماع زوم: ' . $e->getMessage()
            ]);

        }
    }


        $session->delete();

        return redirect()
            ->route('teacher.remote-sessions.index')
            ->with('success', 'تم حذف الحصة بنجاح.');
    }
}
