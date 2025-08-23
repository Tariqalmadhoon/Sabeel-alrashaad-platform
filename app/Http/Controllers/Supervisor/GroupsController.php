<?php

namespace App\Http\Controllers\Supervisor;

use App\Models\User;
use App\Models\Group;
use App\Models\Center;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
 use niklasravnsborg\LaravelPdf\Facades\Pdf as PDF;

use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\GroupsExportSupervisor;


class GroupsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index()
{
    $user = Auth::user();

    // التحقق من وجود مركز للمستخدم
    $centerId = optional($user->center)->id;

    if ($centerId) {
        // إذا كان للمستخدم مركز، استرجاع المجموعات التي تنتمي إلى هذا المركز
        $groups = Group::where('center_id', $centerId)->get();
    } else {
        // إذا لم يكن للمستخدم مركز، عرض صفحة المجموعات الفارغة مع رسالة تنبيه
        $groups = []; // المجموعات ستكون فارغة هنا
        // session()->flash('alert', 'لا يمكنك عرض المجموعات لأنك لا تمتلك مركزًا مرتبطًا بحسابك.');
    }

    // عرض الصفحة سواء كانت المجموعات موجودة أم لا
    return view('supervisor.groups.index', compact('groups', 'user'));
}





    /**
     * Show the form for creating a new resource.
     */
public function create()
{
    $supervisor = Auth::user();

    // جلب المركز اللي يتبعه المشرف الحالي فقط
    $centers = Center::where('supervisor_id', $supervisor->id)->get();

    // جلب المعلمين المرتبطين فقط بهذا المركز واللي ما عندهم مجموعة
    $teachers = User::where('role', 'teacher')
        ->where('center_id', $centers->first()?->id)
        ->whereDoesntHave('group') // هذه هي الإضافة المهمة
        ->get();



    return view('supervisor.groups.create', compact('centers', 'teachers', 'supervisor'));
}



public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required',
        'center_id' => 'required|exists:centers,id',
        'teacher_id' => [
            'required',
            'exists:users,id',
            function ($attribute, $value, $fail) use ($request) {
                $existingGroup = Group::where('teacher_id', $value)->first();
                if ($existingGroup) {
                    $fail('هذا المعلم لديه مجموعة مسجلة مسبقاً (' . $existingGroup->name . ')');
                }
            },
        ],
        'level' => 'nullable|integer',
        'start_time' => 'nullable',
        'end_time' => 'nullable',
        'days' => 'nullable|array'
    ]);

    $validated['days'] = implode(',', $request->input('days', []));

    // حفظ المجموعة
    $group = Group::create($validated);

    // تحديث center_id للمعلم تلقائيًا لو مش مرتبط
    $teacher = User::find($validated['teacher_id']);
    if (!$teacher->center_id) {
        $teacher->center_id = $validated['center_id'];
        $teacher->save();
    }

    return redirect()->route('supervisor.groups.index')->with('success', 'تمت إضافة المجموعة بنجاح');
}



    /**
     * Display the specified resource.
     */
    public function show(Group $group)
    {
             // حمّل العلاقات لسرعة العرض
        $group->load([
            'teacher:id,name',
            'center:id,name',
            'students' => function($q){
                $q->select('users.id','users.name','users.phone')
                  ->withPivot('enrollment_date','status');
            }
        ]);

        return view('supervisor.groups.show', compact('group'));
    }

    /**
     * Show the form for editing the specified resource.
     */
   public function edit(Group $group)
{
    $supervisor = Auth::user();

    $centers = Center::where('supervisor_id', $supervisor->id)->get();

    $teachers = User::where('role', 'teacher')
        ->where('center_id', $centers->first()?->id)
        ->get();

    return view('supervisor.groups.edit', compact('group', 'centers', 'teachers'));
}

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, string $id)
{
    $group = Group::findOrFail($id);

    //هين عملت موضوع الفلترة بحيث لو تم التلاعب في المتصفح وحاول خد يربط بمعلم حارج المنصة اما الدالة ورسالة الحطا ما الهم لازمة لانه من الاساس المشرف لا يرى الا المعلمين الخاصين بمركزه


    $validated = $request->validate([
        'name' => 'required',
        'center_id' => 'required|exists:centers,id',
        'teacher_id' => [
            'required',
            'exists:users,id',
            function ($attribute, $value, $fail) use ($request, $id) {
                $existingGroup = Group::where('teacher_id', $value)
                    ->where('id', '!=', $id)
                    ->first();
                if ($existingGroup) {
                    $fail('هذا المعلم لديه مجموعة مسجلة مسبقاً (' . $existingGroup->name . ')');
                }
            },
        ],
        'level' => 'nullable|integer',
        'start_time' => 'nullable',
        'end_time' => 'nullable',
        'days' => 'nullable|array'
    ]);

    $validated['days'] = implode(',', $request->input('days', []));

     $group->update($validated);

     $teacher = User::find($validated['teacher_id']);
    if (!$teacher->center_id) {
        $teacher->center_id = $validated['center_id'];
        $teacher->save();
    }

    return redirect()->route('supervisor.groups.index')->with('success', 'تم تحديث بيانات المجموعة بنجاح');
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







public function exportGroupsExcel()
{
    $user = Auth::user();

    // التحقق من وجود مركز للمستخدم
    $centerId = optional($user->center)->id;

    if ($centerId) {
        // إذا كان للمستخدم مركز، استرجاع المجموعات التي تنتمي إلى هذا المركز
        $groups = Group::where('center_id', $centerId)->get();
    } else {
        $groups = [];
    }

    // تمرير المجموعات إلى الكلاس وتصديرها
    return Excel::download(new GroupsExportSupervisor($groups), 'supervisorGroups.xlsx');
}




public function exportGroupsPdf()
{
    $centerId = auth()->user()->center_id ?? auth()->user()->center?->id;

    // استرجاع المجموعات التي تخص المركز
    $groups = \App\Models\Group::where('center_id', $centerId)
        ->with(['teacher', 'center']) // تحميل المعلم والمركز مع البيانات
        ->orderBy('name')
        ->get();

    // تحميل الـ view وتصدير الـ PDF
    $pdf = \PDF::loadView('pdf.groups', compact('groups'));

    // تنزيل الملف
    return $pdf->download('groupsSupervisor.pdf');
    // أو للعرض داخل المتصفح:
    // return $pdf->inline('groups.pdf');
}


}
