<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Group;
use App\Models\Center;
use Illuminate\Http\Request;
use App\Exports\GroupsExport;
use App\Http\Controllers\Controller;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;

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
    $centers = Center::all();
    $groups = Group::all();
    $teachers = User::where('role', 'teacher')->get();
    return view('admin.groups.create', compact('centers', 'teachers'));
        // return view('admin.groups.create');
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

        $validated['days'] = implode(',', $request->input('days', []));

        Group::create($validated);
        return redirect()->route('admin.groups.index')->with('success', 'تمت إضافة المركز بنجاح');
    }




    public function edit($id)
{
    $group = Group::findOrFail($id);
    $centers =Center::all();
    $teachers  =User::where('role' ,'teacher')->get();

    return view('admin.groups.edit', compact('group' , 'centers' , 'teachers'));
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

        $pdf = PDF::loadView('pdf.groups', compact('groups'))
                  ->setOption('orientation','Landscape')
                  ->setOption('enable-local-file-access', true);

        return $pdf->download('groups.pdf'); // أو ->inline('groups.pdf')
    }
}
