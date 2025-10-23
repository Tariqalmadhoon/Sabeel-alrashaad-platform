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

 use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StudentsExport;

use niklasravnsborg\LaravelPdf\Facades\Pdf as PDF;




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





public function edit($id)
{
    $teacher = Auth::user();
    $teacherId = $teacher->id;

    // الطالب يجب أن يكون طالباً وموجوداً ضمن مجموعة يدرّسها هذا المعلّم
    $student = User::where('role','student')
        ->whereHas('groupsAsStudent', fn($q)=>$q->where('teacher_id',$teacherId))
        ->findOrFail($id);

    $groups = Group::where('teacher_id', $teacherId)->select('id','name')->get();

    return view('teacher.students.edit', compact('student','groups','teacher'));
}

public function update(Request $request, $id)
{
    $teacherId = auth()->id();

    // التحقق أن الطالب فعلاً ضمن نطاق المعلّم
    $student = User::where('role','student')
        ->whereHas('groupsAsStudent', fn($q)=>$q->where('teacher_id',$teacherId))
        ->findOrFail($id);

    $data = $request->validate([
        'group_id' => [
            'required',
            Rule::exists('groups','id')->where(fn($q)=>$q->where('teacher_id',$teacherId)),
        ],
        'name'       => 'required|string|max:255',
        'email'      => ['required','email', Rule::unique('users','email')->ignore($student->id)],
        // في التعديل الباسوورد اختياري
        'password'   => 'nullable|string|min:8|confirmed',
        'gender'     => 'nullable|in:male,female',
        'birth_date' => 'nullable|date',
        'phone'      => 'nullable|string|max:20',
        'address'    => 'nullable|string|max:255',
        'image'      => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
    ]);

    DB::transaction(function () use ($student, $data, $request) {
        // تحديث بيانات المستخدم
        $update = [
            'name'       => $data['name'],
            'email'      => $data['email'],
            'gender'     => $data['gender']     ?? null,
            'birth_date' => $data['birth_date'] ?? null,
            'phone'      => $data['phone']      ?? null,
            'address'    => $data['address']    ?? null,
        ];
        if (!empty($data['password'])) {
            $update['password'] = Hash::make($data['password']);
        }
        $student->update($update);

        // تحديث/إنشاء قيد الالتحاق بالمجموعة (ضمان قيد واحد فعّال)
        // إن كنت تحتفظ بحقول إضافية في enrollments حسِّن ال-upsert accordingly
        DB::table('enrollments')->updateOrInsert(
            ['student_id' => $student->id],
            [
                'group_id'        => $data['group_id'],
                'status'          => 'active',
                'enrollment_date' => now(),
                'updated_at'      => now(),
                'created_at'      => now(), // لن يُستخدم إن كان السجل موجوداً
            ]
        );

        // الصورة (اختياري): حذف القديمة وإنشاء الجديدة
        if ($request->hasFile('image')) {
            if ($student->image) {
                // إذا عندك تخزين مختلف عدّل المسار
                File::delete(public_path('images/'.$student->image->path));
                $student->image()->delete();
            }
            $imgName = uniqid().'_'.time().'_'.$request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('images'), $imgName);
            $student->image()->create(['path' => $imgName]);
        }
    });

    return redirect()->route('teacher.students.index')->with('success','تم تعديل بيانات الطالب بنجاح.');
}


public function destroy(){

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







private function studentsRowsForTeacher(int $teacherId)
{
    // نجيب الطلاب المرتبطين بمجموعات هذا المعلّم فقط
    return DB::table('users')
        ->join('enrollments', 'users.id', '=', 'enrollments.student_id')
        ->join('groups', 'groups.id', '=', 'enrollments.group_id')
        ->where('users.role', 'student')
        ->where('groups.teacher_id', $teacherId)
        ->select(
            'users.id',
            'users.name',
            'users.email',
            'users.phone',
            'users.gender',
            'users.birth_date',
            'groups.name as group_name',
            DB::raw('DATE(enrollments.enrollment_date) as enrollment_date')
        )
        ->orderBy('users.name')
        ->get();
}

public function exportStudentsExcel(Request $request)
{
    $teacherId = auth()->id();
    $rows = $this->studentsRowsForTeacher($teacherId);

    $filename = 'students_'.$teacherId.'_'.now()->format('Ymd_His').'.xlsx';
    return Excel::download(new StudentsExport($rows), $filename);
}

public function exportStudentsPdf(Request $request)
{
    $teacherId = auth()->id();
    $rows = $this->studentsRowsForTeacher($teacherId);

    $pdf = Pdf::loadView(
        'teacher.students.pdf',
        [
            'rows'         => $rows,
            'teacher'      => auth()->user(),
            'generated_at' => now(),
        ],
        [], // mergeData
        [
            // خيارات mPDF
            'format'       => 'A4',       // أو 'A4-L' فقط لو أردت دمج المقاس+الاتجاه
            'orientation'  => 'L',        // L=Landscape, P=Portrait
            'margin_top'    => 10,
            'margin_right'  => 10,
            'margin_bottom' => 10,
            'margin_left'   => 10,

            // لتحسين العربية/RTL (اختياري لكن مفيد)
            'mode'             => 'utf-8',
            'autoScriptToLang' => true,
            'autoLangToFont'   => true,
            'default_font'     => 'dejavusans', // أو خط عربي مخصص إن أضفته
        ]
    );

    $filename = 'students_'.$teacherId.'_'.now()->format('Ymd_His').'.pdf';
    return $pdf->download($filename);
}


}
