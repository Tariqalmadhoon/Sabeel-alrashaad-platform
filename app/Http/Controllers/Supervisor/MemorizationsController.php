<?php

namespace App\Http\Controllers\Supervisor;

use App\Models\Center;
use App\Models\Memorization;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MemorizationsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    $supervisorId = auth()->id();

    $memorizations = \App\Models\Memorization::query()
        ->with(['student:id,name', 'teacher:id,name'])
        ->forSupervisor($supervisorId)
        ->latest('date')
        ->distinct()          // لتفادي التكرار إن تحققت المسارين معًا
        ->paginate(20);

    return view('supervisor.memorizations.index', compact('memorizations'));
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
