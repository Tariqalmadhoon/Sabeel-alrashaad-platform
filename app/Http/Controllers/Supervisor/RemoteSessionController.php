<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\RemoteSession;
use Illuminate\Http\Request;

class RemoteSessionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index()
{
    $supervisor = auth()->user();
    $centerId   = optional($supervisor->center)->id; // حماية من null

    // لو ما في مركز للمشرف، رجّع قائمة فاضية
    if (!$centerId) {
        $sessions = collect();
        return view('supervisor.remote_sessions.index', compact('sessions'));
    }

      $sessions = RemoteSession::with(['teacher'])
        ->whereHas('teacher', function ($q) use ($centerId) {
            $q->where('center_id', $centerId);
        })
        ->latest('start_time')
        ->get();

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
