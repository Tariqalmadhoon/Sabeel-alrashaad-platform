<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\RemoteSession;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;


class RemoteSessionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
 public function index(Request $r)
    {
        $user = auth()->user();

        // حدد مراكز المشرف (يدعم علاقة واحدة أو أكثر)
        $centerIds = collect([ optional($user->center)->id ])->filter();
        if (method_exists($user, 'centers')) {
            $centerIds = $centerIds->merge($user->centers()->pluck('id'))->unique()->values();
        }

        if ($centerIds->isEmpty()) {
            $sessions = collect();
            return view('supervisor.remote_sessions.index', compact('sessions'));
        }

        // ===== الفلاتر =====
        $q = RemoteSession::with(['teacher:id,name,center_id'])
            ->whereHas('teacher', fn($t) => $t->whereIn('center_id', $centerIds))
            ->when($r->filled('search'), fn($qq) => $qq->where('title', 'like', '%'.$r->search.'%')
                ->orWhereHas('teacher', fn($t) => $t->where('name', 'like', '%'.$r->search.'%')))
            ->when($r->filled('date_from'), fn($qq) => $qq->whereDate('start_time', '>=', $r->date_from))
            ->when($r->filled('date_to'), fn($qq) => $qq->whereDate('start_time', '<=', $r->date_to))
            ->when($r->filled('status'), function($qq) use ($r) {
                $now = Carbon::now();
                if ($r->status == 'upcoming') {
                    $qq->where('start_time', '>', $now);
                } elseif ($r->status == 'live') {
                    $qq->where('start_time', '<=', $now)
                       ->whereRaw('DATE_ADD(start_time, INTERVAL duration MINUTE) > ?', [$now]);
                } elseif ($r->status == 'ended') {
                    $qq->whereRaw('DATE_ADD(start_time, INTERVAL duration MINUTE) <= ?', [$now]);
                }
            });

        $sessions = $q->orderByDesc('start_time')
                      ->paginate(15)
                      ->withQueryString();

        return view('supervisor.remote_sessions.index', compact('sessions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
