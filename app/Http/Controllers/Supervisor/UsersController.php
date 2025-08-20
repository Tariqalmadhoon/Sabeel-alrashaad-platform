<?php

// namespace App\Http\Controllers\supervisor;

// use App\Models\User;
// use App\Models\Center;
// use Illuminate\Http\Request;
// use App\Http\Controllers\Controller;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\Hash;


// class UsersController extends Controller
// {
//     /**
//      * Display a listing of the resource.
//      */
// public function index()
// {
//     $supervisorId = Auth::id();
//     $center = Center::where('supervisor_id', $supervisorId)->first();

//     if (!$center) {
//         return redirect()->back()->with('error', 'لم يتم تعيين مركز لهذا المشرف بعد.');
//     }

//     $users = User::where('role', 'teacher')
//         ->where('center_id', $center->id)
//         ->paginate(10);

//     return view('supervisor.users.index', compact('users'));
// }

//    public function create()
// {
//     $roles = [
//          'teacher' => 'معلم',
//     ];

//     $centers = Center::all();

//     return view('supervisor.users.create', compact('roles', 'centers'));
// }

//     public function store(Request $request)
//     {

//          $validated = $request->validate([
//             'name' => 'required|string|max:255',
//             'email' => 'required|email|unique:users',
//             'password' => 'required|string|min:6',
//             'role' => 'required|in:teacher',
//             'gender' => 'nullable|in:male,female',
//             'birth_date' => 'nullable|date',
//             'phone' => 'nullable|string|max:20',
//             'address' => 'nullable|string|max:255',
//             'center_id' => 'nullable|exists:centers,id'

//         ]);

//         $validated['password'] = Hash::make($validated['password']);

//         User::create($validated);

//         return redirect()->route('supervisor.users.index')->with('success', 'تمت إضافة المستخدم بنجاح');
//     }

//     public function edit($id)
//     {
//         $user = User::findOrFail($id);
//         return view('supervisor.users.edit', compact('user'));
//     }

//     public function update(Request $request, $id)
//     {
//         $user = User::findOrFail($id);

//         $validated = $request->validate([
//             'name' => 'prohibited|string|max:255',
//             'email' => 'prohibited|email|unique:users,email,' . $id,
//             'role' => 'required|in:supervisor,teacher,student',
//             'password' => 'nullable|string|min:6',
//             'gender' => 'nullable|in:male,female',
//             'birth_date' => 'nullable|date',
//             'phone' => 'nullable|string|max:20',
//             'address' => 'nullable|string|max:255',
//         ]);

//         if ($request->filled('password')) {
//             $validated['password'] = Hash::make($request->password);
//         } else {
//             unset($validated['password']);
//         }

//         $user->update($validated);

//         return redirect()->route('supervisor.users.index')->with('success', 'تم تعديل المستخدم بنجاح');
//     }

//     public function destroy($id)
//     {
//         $user = User::findOrFail($id);
//         $user->delete();

//         return redirect()->route('supervisor.users.index')->with('success', 'تم حذف المستخدم بنجاح');
//     }
// }




namespace App\Http\Controllers\Supervisor; // تأكد من تطابق اسم المجلد

use App\Models\User;
use App\Models\Center;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UsersController extends Controller
{
    public function index()
    {
        $supervisorId = Auth::id();
        $centerId = Center::where('supervisor_id', $supervisorId)->value('id');

        if (!$centerId) {
            return back()->with('error', 'لم يتم تعيين مركز لهذا المشرف بعد.');
        }

        $users = User::where('role', 'teacher')
            ->where('center_id', $centerId)
            ->paginate(10);

        return view('supervisor.users.index', compact('users'));
    }

    public function create()
    {
        // إن كان لديك قائمة أدوار في الواجهة، أبقِها teacher فقط
        $roles = ['teacher' => 'معلم'];

        // يمكن تمرير المركز للواجهة إن رغبت فقط بالعرض
        $center = Center::where('supervisor_id', Auth::id())->first();

        return view('supervisor.users.create', [
            'roles'  => $roles,
            'center' => $center,
            'user'   => new User(),      // لملف الفورم المشترك
            'isEdit' => false,           // لتعطيل/تفعيل الحقول في الـ form
        ]);
    }

    public function store(Request $request)
    {
        $supervisorId = Auth::id();
        $centerId = Center::where('supervisor_id', $supervisorId)->value('id');

        if (!$centerId) {
            return back()->with('error', 'لم يتم تعيين مركز لهذا المشرف بعد.');
        }

        $validated = $request->validate([
            'name'       => ['required','string','max:255'],
            'email'      => ['required','email','max:255','unique:users,email'],
            'password'   => ['required','string','min:6'],
            // نُثبّت الدور مركزياً ولا نأخذ من الطلب
            // 'role'    => ['in:teacher'],
            'gender'     => ['nullable','in:male,female'],
            'birth_date' => ['nullable','date'],
            'phone'      => ['nullable','string','max:20'],
            'address'    => ['nullable','string','max:255'],
            // لا نسمح بإرسال center_id من الواجهة حتى لا يتم التلاعب
        ]);

        $validated['password']  = Hash::make($validated['password']);
        $validated['role']      = 'teacher';  // نثبّت الدور
        $validated['center_id'] = $centerId;  // نثبّت المركز للمشرف الحالي

        User::create($validated);

        return redirect()->route('supervisor.users.index')->with('success', 'تمت إضافة المستخدم بنجاح');
    }

    public function edit($id)
    {
        $supervisorId = Auth::id();
        $centerId = Center::where('supervisor_id', $supervisorId)->value('id');

        $user = User::whereKey($id)
            ->where('role', 'teacher')      // لا تعدّل إلا معلم
            ->where('center_id', $centerId) // من نفس مركز المشرف
            ->firstOrFail();

        return view('supervisor.users.edit', [
            'user'   => $user,
            'isEdit' => true, // لتعطيل الحقول في الـ form المشترك
        ]);
    }

    public function update(Request $request, $id)
    {
        $supervisorId = Auth::id();
        $centerId = Center::where('supervisor_id', $supervisorId)->value('id');

        $user = User::whereKey($id)
            ->where('role', 'teacher')
            ->where('center_id', $centerId)
            ->firstOrFail();

        // نمنع كلياً تعديل الاسم والإيميل والدور والمركز
        $validated = $request->validate([
            'name'       => ['prohibited'],
            'email'      => ['prohibited'],
            'role'       => ['prohibited'],
            'center_id'  => ['prohibited'],

            'password'   => ['nullable','string','min:6'],
            'gender'     => ['nullable','in:male,female'],
            'birth_date' => ['nullable','date'],
            'phone'      => ['nullable','string','max:20'],
            'address'    => ['nullable','string','max:255'],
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
        $supervisorId = Auth::id();
        $centerId = Center::where('supervisor_id', $supervisorId)->value('id');

        $user = User::whereKey($id)
            ->where('role', 'teacher')
            ->where('center_id', $centerId)
            ->firstOrFail();

        // لا تحذف نفسك لو صادف
        if ($user->id === $supervisorId) {
            return back()->with('error', 'لا يمكنك حذف حسابك.');
        }

        $user->delete();

        return redirect()->route('supervisor.users.index')->with('success', 'تم حذف المستخدم بنجاح');
    }
}
