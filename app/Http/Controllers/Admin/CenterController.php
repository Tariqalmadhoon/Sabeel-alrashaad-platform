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
     $supervisors = User::where('role', 'supervisor')
                        ->whereNotIn('id', Center::whereNotNull('user_id')->pluck('user_id'))
                        ->get();

    return view('admin.centers.create', compact('supervisors'));
}

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'name' => 'required',
            'user_id' => 'required|exists:users,id',
            'location' => 'required|string|max:255',
            'contact_phone' => 'required|string|max:10',
            'opening_time' => 'required|date_format:H:i',
            'closing_time' => 'required|date_format:H:i|after:opening_time',
            'contact_email' => 'required|email|max:255|unique:centers,contact_email',
        ]);


        $center = new Center();
        $center->name = $request->name;
        $center->user_id = $request->user_id;
        $center->location = $request->location;
        $center->description = $request->description;
        $center->contact_phone = $request->contact_phone;
        $center->contact_email = $request->contact_email;
        $center->opening_time = $request->opening_time;
        $center->closing_time = $request->closing_time;
        $center->save();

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
