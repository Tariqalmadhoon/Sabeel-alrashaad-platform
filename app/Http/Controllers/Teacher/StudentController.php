<?php
namespace App\Http\Controllers\Teacher;

use App\Models\User;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;




class StudentController extends Controller
{
    public function index()
    {
        $teacher =Auth::user();
        $teacherId = auth()->id();

        $students = User::where('role', 'student')
            ->whereHas('groupsAsStudent', function ($query) use ($teacherId) {
                $query->where('teacher_id', $teacherId);
            })
            ->get();

        return view('teacher.students.index', compact('students' ,'teacher'));
    }

 public function show($id)
{
    $teacherId = auth()->id();

    $student = User::where('role','student')
        ->whereHas('groupsAsStudent', fn($q)=>$q->where('teacher_id',$teacherId))
        ->findOrFail($id);

    return view('teacher.students.profile', compact('student'));
}


public function create()
{
    $teacher = Auth::user();
    $groups  = Group::where('teacher_id', $teacher->id)
                    ->select('id','name')
                    ->get();

    return view('teacher.students.create', compact('groups','teacher'));
}
public function store(Request $request)
{
    $teacherId = auth()->id();

    $data = $request->validate([
        'group_id' => [
            'required',
            Rule::exists('groups','id')->where(fn($q)=>$q->where('teacher_id',$teacherId))
        ],
        'name'       => 'required|string|max:255',
        'email'      => 'required|email|unique:users,email',
        'password'   => 'required|string|min:8', // خليه confirmed وأضف حقل password_confirmation بالفورم
        'gender'     => 'nullable|in:male,female',
        'birth_date' => 'nullable|date',
        'phone'      => 'nullable|string|max:20',
        'address'    => 'nullable|string|max:255',
    ]);

    return DB::transaction(function() use ($data) {
        $student = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => 'student',
            'gender'     => $data['gender']     ?? null,
            'birth_date' => $data['birth_date'] ?? null,
            'phone'      => $data['phone']      ?? null,
            'address'    => $data['address']    ?? null,
        ]);

        DB::table('enrollments')->insert([
            'student_id'      => $student->id,
            'group_id'        => $data['group_id'],
            'status'          => 'active',
            'enrollment_date' => now(),
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        return redirect()->route('teacher.students.index')
            ->with('success','تمت إضافة الطالب وربطه بالمجموعة.');
    });
}



     function st_profile($id) {
        $teacher=Auth::user();
         $student =User::where('role','student')->findOrFail($id);
        return view('teacher.students.profile', compact('student','teacher'));
    }

    function st_profile_data(Request $request , $id) {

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
        $student =User::where('role','student')->findOrFail($id);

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

        $student->update($data);

        if($request->hasFile('image')) {
            if($student->image) {
                File::delete(public_path('images/'.$student->image->path));
                $student->image()->delete();
            }
            $img_name = rand().time().$request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('images'), $img_name);
            $student->image()->create([
                'path' => $img_name
            ]);
        }




        return redirect()->back()->with('msg', 'Profile updated successfully');
    }




}
