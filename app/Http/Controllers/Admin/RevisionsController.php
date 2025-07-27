<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Revision;
use App\Models\User;


class RevisionsController extends Controller
{

    public function index()
    {
    $revisions = Revision::with(['student', 'teacher'])->get();
    return view('admin.revisions.index', compact('revisions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $students =User::where('role', 'student')->get();
        $teachers =User::where('role', 'teacher')->get();
        return view('admin.revisions.create', compact('students', 'teachers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

           $request->validate([
            'student_id' => 'required|exists:users,id',
            'teacher_id' => 'required|exists:users,id',
            'surah' => 'required|string|max:255',
            'from_verse' => 'required|integer',
            'to_verse' => 'required|integer',
             'evaluation' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'date' => 'required|date',
    ]);

    Revision::create($request->all());

    return redirect()->route('admin.revisions.index')->with('success', 'تم إضافة التسميع بنجاح.');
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


