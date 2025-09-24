<?php

namespace App\Http\Controllers\Supervisor; // تأكد من تطابق اسم المجلد

use App\Models\User;
use App\Models\Center;
use App\Exports\UsersExport;
use Illuminate\Http\Request;
use App\Exports\TeachersExport;
use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Auth;
 use niklasravnsborg\LaravelPdf\Facades\Pdf as PDF;

use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Hash;



 use App\Exports\TeachersPdfExport;



class UsersController extends Controller
{
 public function index()
{
    $supervisorId = Auth::id();
    $centerId = Center::where('supervisor_id', $supervisorId)->value('id');

    // جهّز الاستعلام
    $query = User::where('role', 'teacher');

    if ($centerId) {
        $query->where('center_id', $centerId);
    } else {
        // أجبره يرجع نتائج فارغة بدون ريدرِكت
        $query->whereRaw('1=0');
    }

    $users = $query->paginate(10);

    // مرّر فلاغ للواجهة لتعرض تنبيه بسيط إن لم يوجد مركز
    $centerMissing = !$centerId;

    return view('supervisor.users.index', compact('users', 'centerMissing'));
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
            'identity_number' => ['nullable','string','max:20'],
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
            'identity_number' => ['nullable','string','max:20'],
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






public function exportTeachersExcel()
{
    return Excel::download(new TeachersExport, 'teachers.xlsx');
}





public function exportTeachersPdf()
{
    $centerId = auth()->user()->center_id ?? auth()->user()->center?->id;

    $teachers = \App\Models\User::where('role', 'teacher') // أو 'محفظ' حسب عندك
        ->where('center_id', $centerId)
        ->orderBy('name')
        ->get();

    $pdf = \PDF::loadView('pdf.teachers', compact('teachers'));

    // نزّل الملف
    return $pdf->download('teachers.pdf');
    // أو للعرض داخل المتصفح:
    // return $pdf->inline('teachers.pdf');
}





}
