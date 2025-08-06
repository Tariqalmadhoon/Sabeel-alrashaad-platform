<?php

namespace App\Http\Controllers\supervisor;

use App\Models\User;
use App\Models\Center;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class UsersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index()
{
    $supervisorId = Auth::id();
    $center = Center::where('supervisor_id', $supervisorId)->first();

    if (!$center) {
        return redirect()->back()->with('error', 'لم يتم تعيين مركز لهذا المشرف بعد.');
    }

    $users = User::where('role', 'teacher')
        ->where('center_id', $center->id)
        ->paginate(10);

    return view('supervisor.users.index', compact('users'));
}

   public function create()
{
    $roles = [
         'teacher' => 'معلم',
    ];

    $centers = Center::all();

    return view('supervisor.users.create', compact('roles', 'centers'));
}

    public function store(Request $request)
    {

         $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6',
            'role' => 'required|in:teacher',
            'gender' => 'nullable|in:male,female',
            'birth_date' => 'nullable|date',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'center_id' => 'nullable|exists:centers,id'

        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('supervisor.users.index')->with('success', 'تمت إضافة المستخدم بنجاح');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('supervisor.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:supervisor,teacher,student',
            'password' => 'nullable|string|min:6',
            'gender' => 'nullable|in:male,female',
            'birth_date' => 'nullable|date',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('supervisor.users.index')->with('success', 'تم تعديل المستخدم بنجاح');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('supervisor.users.index')->with('success', 'تم حذف المستخدم بنجاح');
    }
}
