<?php
namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Center;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class UsersController extends Controller
{
    public function index()
    {


        $users = User::paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {

        $centers=Center::all();
     $roles = [
    'admin' => 'مشرف عام',
    'supervisor' => 'مشرف مركز',
    'teacher' => 'معلم',
    'student' => 'طالب',
];
 return view('admin.users.create', compact('roles','centers'));
     }

    // public function store(Request $request)
    // {
    //     $validated = $request->validate([
    //         'name' => 'required|string|max:255',
    //         'email' => 'required|email|unique:users',
    //         'password' => 'required|string|min:6',
    //         'role' => 'required|in:admin,supervisor,teacher,student',
    //         'gender' => 'nullable|in:male,female',
    //         'birth_date' => 'nullable|date',
    //         'phone' => 'nullable|string|max:20',
    //         'address' => 'nullable|string|max:255',
    //     ]);

    //     $validated['password'] = Hash::make($validated['password']);

    //     User::create($validated);

    //     return redirect()->route('admin.users.index')->with('success', 'تمت إضافة المستخدم بنجاح');
    // }



    public function store(Request $request)
{

     $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6',
        'role' => 'required|in:admin,supervisor,teacher,student',
        'gender' => 'nullable|in:male,female',
        'phone' => 'nullable|string|max:15',
        'birth_date' => 'nullable|date',
        'address' => 'nullable|string|max:255',
        'center_id' => 'nullable|exists:centers,id'
    ]);

   $user = new User();
$user->fill(collect($validated)->except('center_id')->toArray());
$user->password = bcrypt($request->password);

// فقط إذا الدور معلم
if ($validated['role'] === 'teacher') {
    $user->center_id = $validated['center_id'];
}
 $user->save();


    return redirect()->route('admin.users.index')->with('success', 'تم إضافة المستخدم بنجاح');
}


    public function edit($id)
    {
        $user = User::findOrFail($id);
          $roles = [
    'admin' => 'مشرف عام',
    'supervisor' => 'مشرف مركز',
    'teacher' => 'معلم',
    'student' => 'طالب',
];
$centers=Center::all();
        return view('admin.users.edit', compact('user','roles' , 'centers'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:admin,teacher,student',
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

        return redirect()->route('admin.users.index')->with('success', 'تم تعديل المستخدم بنجاح');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'تم حذف المستخدم بنجاح');
    }
}
