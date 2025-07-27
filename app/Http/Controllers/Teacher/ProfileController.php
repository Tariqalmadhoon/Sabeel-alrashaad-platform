<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;






class ProfileController extends Controller
{
     function profile() {
        $teacher = Auth::user();
        return view('teacher.profile', compact('teacher'));
    }

    function profile_data(Request $request) {

        $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'nullable|string|max:255',
        'birth_date' => 'nullable|date',
        'address' => 'nullable|string|max:255',
        'gender' => 'nullable|in:male,female',
        'current_password' => 'required_with:password',
        'password' => 'nullable|min:8|confirmed',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        /** @var User $teacher */
        $teacher = Auth::user();

        $data = [
        'name' => $request->name,
        'phone' => $request->phone,
        'birth_date' => $request->birth_date,
        'address' => $request->address,
        'gender' => $request->gender,
        ];

        if($request->has('password')) {
            $data['password'] = bcrypt($request->password);
        }

        $teacher->update($data);

        if($request->hasFile('image')) {
            if($teacher->image) {
                File::delete(public_path('images/'.$teacher->image->path));
                $teacher->image()->delete();
            }
            $img_name = rand().time().$request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('images'), $img_name);
            $teacher->image()->create([
                'path' => $img_name
            ]);
        }




        return redirect()->back()->with('msg', 'Profile updated successfully');
    }

    function check_password(Request $request) {
        return Hash::check($request->password, Auth::user()->password);
    }

}
