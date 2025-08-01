<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Center;
use App\Models\User;

use Illuminate\Http\Request;

class CenterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
       public function index()
    {
        $centers = Center::all();
        return view('admin.centers.index', compact('centers'));
    }

    public function create()
    {
         $supervisors=User::where('role','supervisor')->get();
        return view('admin.centers.create' ,compact('supervisors'));
    }

  public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'contact_email' => 'nullable|email',
        'supervisor_id' => 'required|exists:users,id',
    ]);

    // تحقق: هل هذا المشرف مربوط بمركز مسبقًا؟
    $alreadyAssigned = User::where('id', $request->supervisor_id)
        ->whereNotNull('center_id')
        ->exists();

    if ($alreadyAssigned) {
        return back()->withErrors([
            'supervisor_id' => 'هذا المشرف مرتبط بالفعل بمركز آخر.'
        ])->withInput();
    }

    // أنشئ المركز
    $center = Center::create($request->all());

    // اربط المشرف بالمركز
    $user = User::find($request->supervisor_id);
    $user->center_id = $center->id;
    $user->save();
    return redirect()->route('admin.centers.index')
        ->with('success', 'تمت إضافة المركز بنجاح');
}




    public function edit($id)
{
    $center = Center::findOrFail($id);
    return view('admin.centers.edit', compact('center'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'contact_email' => 'nullable|email',
     ]);

    $center = Center::findOrFail($id);
    $center->update($request->all());

    return redirect()->route('admin.centers.index')->with('success', 'تم تعديل بيانات المركز بنجاح');
}

public function destroy($id)
{
    $center = Center::findOrFail($id);
    $center->delete();

    return redirect()->route('admin.centers.index')->with('success', 'تم حذف المركز بنجاح');


}

}
