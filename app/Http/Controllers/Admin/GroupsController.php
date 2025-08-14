<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Group;
use App\Models\Center;
use Illuminate\Http\Request;
use App\Exports\GroupsExport;
use App\Http\Controllers\Controller;
use niklasravnsborg\LaravelPdf\Facades\Pdf as PDF;

 use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CentersExport; // لو ما أنشأته للحين، شوف السطر تحت

class GroupsController extends Controller
{
         public function index()
    {
        $groups = Group::all();
         return view('admin.groups.index', compact('groups'));
    }

  public function create()
{
    // الحصول على جميع المراكز
    $centers = Center::all();

    // الحصول على المعلمين الذين ليس لديهم مجموعة مرتبطة
    $teachers = User::where('role', 'teacher')
                    ->whereDoesntHave('group') // تحقق من أن المعلم ليس مرتبطًا بأي مجموعة
                    ->get();

    return view('admin.groups.create', compact('centers', 'teachers'));
}


   public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required',
        'center_id' => 'required|exists:centers,id',
        'teacher_id' => 'required|exists:users,id',
        'level' => 'nullable|integer',
        'start_time' => 'nullable',
        'end_time' => 'nullable',
        'days' => 'nullable|array'
    ]);

    // تحقق من أن المعلم ليس لديه مجموعة موجودة بالفعل
    $existingGroup = Group::where('teacher_id', $request->input('teacher_id'))->first();

    if ($existingGroup) {
        return redirect()->back()->withErrors(['teacher_id' => 'هذا المعلم مرتبط بالفعل بمجموعة أخرى.']);
    }

    $validated['days'] = implode(',', $request->input('days', []));

    Group::create($validated);
    return redirect()->route('admin.groups.index')->with('success', 'تمت إضافة المجموعة بنجاح');
}





public function edit($id)
{
    $group = Group::findOrFail($id);
    $centers = Center::all();

    // الحصول على المعلمين الذين ليس لديهم مجموعة مرتبطة باستثناء المعلم الحالي
    $teachers = User::where('role', 'teacher')
                    ->whereDoesntHave('group') // تحقق من أن المعلم ليس مرتبطًا بأي مجموعة
                    ->orWhere('id', $group->teacher_id) // يسمح بتعديل المعلم الحالي
                    ->get();

    return view('admin.groups.edit', compact('group', 'centers', 'teachers'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'center_id' => 'required|exists:centers,id',
        'teacher_id' => 'required|exists:users,id',
        'level' => 'nullable|integer',
        'start_time' => 'nullable',
        'end_time' => 'nullable',
        'days' => 'nullable|array'
    ]);

    $group = Group::findOrFail($id);
    $data = $request->all();
    $data['days'] = implode(',', $request->input('days', []));
    $group->update($data);

    return redirect()->route('admin.groups.index')->with('success', 'تم تعديل بيانات المجموعة بنجاح');
}




public function destroy($id)
{
    $group = Group::findOrFail($id);
    $group->delete();

    return redirect()->route('admin.groups.index')->with('success', 'تم حذف المجموعة بنجاح');


}


  public function exportExcel()
    {
        return Excel::download(new GroupsExport, 'groups.xlsx');
    }

    public function exportPdf()
    {
        $groups = Group::with(['center','teacher'])->get();

        $pdf = PDF::loadView('pdf.groups', compact('groups'));

        return $pdf->download('groups.pdf'); // أو ->inline('groups.pdf')
    }
}
