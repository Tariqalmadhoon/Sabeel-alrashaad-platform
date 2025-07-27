<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Center;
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
        return view('admin.centers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'contact_email' => 'nullable|email',
        ]);

        Center::create($request->all());

        return redirect()->route('admin.centers.index')->with('success', 'تمت إضافة المركز بنجاح');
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
