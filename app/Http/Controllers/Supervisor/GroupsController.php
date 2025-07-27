<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\User;
use App\Models\Center;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;


class GroupsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $groups =Group::all();
        $supervisor =Auth::user();
        return view('supervisor.groups.index',compact('groups' ,'supervisor'));
    }

    /**
     * Show the form for creating a new resource.
     */
     public function create()
    {
    $supervisor =Auth::user();
    $centers = Center::all();
    $groups = Group::all();
    $teachers = User::where('role', 'teacher')->get();
    return view('supervisor.groups.create', compact('centers', 'teachers','supervisor'));
        // return view('admin.groups.create');
    }



  public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required',
        'center_id' => 'required|exists:centers,id',
        'teacher_id' => [
            'required',
            'exists:users,id',
            function ($attribute, $value, $fail) { //Closure
                // التحقق من أن المعلم ليس لديه مجموعة مسبقاً
                $existingGroup = Group::where('teacher_id', $value)->first();
                if ($existingGroup) {
                    $fail('هذا المعلم لديه مجموعة مسجلة مسبقاً (' . $existingGroup->name . ')');
                }
            }
        ],
        'level' => 'nullable|integer',
        'start_time' => 'nullable',
        'end_time' => 'nullable',
        'days' => 'nullable|array'
    ]);

    $validated['days'] = implode(',', $request->input('days', []));

    Group::create($validated);
    return redirect()->route('supervisor.groups.index')->with('success', 'تمت إضافة المجموعة بنجاح');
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
        $group =Group::findOrFail($id);
        $group->delete();
        return redirect()->route('supervisor.groups.index');


    }
}
