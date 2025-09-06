<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Group;
use App\Models\Center;
use App\Models\Conversation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreChannelRequest;
use App\Http\Requests\UpdateChannelRequest;


class ChannelController extends Controller
{
    public function index()
    {
        $channels = Conversation::withCount('participants')->latest()->get();
        return view('admin.channel.index', compact('channels'));
    }

    public function create()
    {
        $types   = ['direct','group','center'];
        $users   = User::orderBy('name')->get(['id','name']);
        $centers = Center::orderBy('name')->get(['id','name']);
        $groups  = Group::orderBy('name')->get(['id','name']);

        return view('admin.channel.create', compact('types','users','centers','groups'));
    }

    public function store(StoreChannelRequest $request)
    {
        $data         = $request->validated();
        $participants = array_values(array_unique($data['participants']));
        $type         = $data['type'];

        // منع تكرار قناة direct لنفس الثنائي
        if ($type === 'direct') {
            [$u1, $u2] = $participants;

            $exists = Conversation::where('type','direct')
                ->whereHas('users', fn($q)=>$q->where('users.id', $u1))
                ->whereHas('users', fn($q)=>$q->where('users.id', $u2))
                ->exists();

            if ($exists) {
                return back()->withInput()->withErrors([
                    'participants' => 'هناك محادثة Direct موجودة أصلًا بين هذين المستخدمين.'
                ]);
            }
        }

        // عنوان افتراضي بحسب النوع إن لم يُرسل
        $title = $data['title'] ?? match ($type) {
            'direct' => 'محادثة ثنائية',
            'group'  => 'قناة مجموعة',
            'center' => 'قناة مركز',
        };

        $createdBy = Auth::id() ?? ($participants[0] ?? null);

        DB::transaction(function () use ($request, $participants, $title, $createdBy) {
            $conversation = Conversation::create([
                'title'      => $title,
                'type'       => $request->type,
                'created_by' => $createdBy,
                'center_id'  => $request->type === 'center' ? $request->center_id : null,
                'group_id'   => $request->type === 'group'  ? $request->group_id  : null,
            ]);

            // أضف المشاركين
            $conversation->addParticipants($participants);
        });

        return redirect()->route('admin.channel.index')->with('ok','تم إنشاء القناة بنجاح.');
    }



public function edit(Conversation $channel)
{
    $users = User::orderBy('name')->get(['id','name']);
    return view('admin.channel.edit', [
        'conversation' => $channel->load('users'), // اسم المتغير داخل البلـيد
        'users'        => $users,
    ]);
}

public function update(UpdateChannelRequest $request, Conversation $channel)
{
    $participants = array_values(array_unique($request->participants));

    // ... منطق الـ direct إن وُجد ...

    DB::transaction(function () use ($request, $channel, $participants) {
        if ($request->filled('title')) {
            $channel->update(['title' => $request->title]);
        }
        $channel->users()->sync($participants);
    });

    return redirect()->route('admin.channel.index')->with('ok','تم التحديث بنجاح.');
}


public function destroy(Conversation $channel)
{
    $channel->delete();
    return redirect()->route('admin.channel.index')->with('ok', 'تم حذف القناة وكل ما يتعلق بها.');
}
}
