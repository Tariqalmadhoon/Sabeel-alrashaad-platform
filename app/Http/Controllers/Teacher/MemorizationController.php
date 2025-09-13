<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Memorization;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Notifications\MemorizationRecorded;
use App\Models\Notification;
use App\Events\UserNotificationPushed;




class MemorizationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
//    public function index()
// {
//         $teacher =Auth::user();
//         $teacherId = auth()->id();

//         $students = User::where('role', 'student')
//             ->whereHas('groupsAsStudent', function ($query) use ($teacherId) {
//                 $query->where('teacher_id', $teacherId);
//             })
//             ->get();

//         $memorizations = Memorization::all();

//             $groups = auth()->user()->groups; // علاقته بالمجموعات


//         return view('teacher.memorizations.create', compact('students' ,'teacher' ,'memorizations' ,'groups'));
// }


   public function index()
    {
         $teacherId = auth()->id();

        // الطلاب المنتمين لمجموعات هذا المعلم
        $students = User::where('role', 'student')
            ->whereHas('groupsAsStudent', function ($query) use ($teacherId) {
                $query->where('teacher_id', $teacherId);
            })->with('groupsAsStudent')->get();

        // السجلات الخاصة بهؤلاء الطلاب فقط
        $memorizations = Memorization::whereIn('student_id', $students->pluck('id'))
            ->with(['student.groupsAsStudent'])
            ->get();

        return view('teacher.memorizations.index', compact('memorizations'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
                $teacher = Auth::user('role' ,'teacher');

        $teacherId = auth()->id();

        $students = User::where('role', 'student')
            ->whereHas('groupsAsStudent', function ($query) use ($teacherId) {
                $query->where('teacher_id', $teacherId);
            })->with('groupsAsStudent')->get();

        $groups = auth()->user()->groups;

        return view('teacher.memorizations.create', compact('students', 'groups' ,'teacher'));
    }

public function store(Request $request)
{
    $validated = $request->validate([
        'data' => 'required|array',
        'data.*.student_id' => 'required|integer|exists:users,id',
        'data.*.surah' => 'required|string',
        'data.*.from_verse' => 'required|integer',
        'data.*.to_verse' => 'required|integer',
        'data.*.status' => 'required|string',
        'data.*.evaluation' => 'required|string',
        'data.*.notes' => 'nullable|string',
        'data.*.date' => 'nullable|date',
    ]);

    foreach ($validated['data'] as $studentData) {
        $memorization = Memorization::create([
            'student_id' => $studentData['student_id'],
            'teacher_id' => auth()->id(),
            'surah'      => $studentData['surah'],
            'from_verse' => $studentData['from_verse'],
            'to_verse'   => $studentData['to_verse'],
            'status'     => $studentData['status'],
            'evaluation' => $studentData['evaluation'],
            'notes'      => $studentData['notes'] ?? null,
            'date'       => $studentData['date'] ?? now(),
        ]);

        // إرسال الإشعار للطالب المعني
   $studentId = $memorization->student_id; // غيّرها حسب اسم عمودك

$notification = Notification::create([
    'user_id'         => $studentId,
    'title'           => 'تم اعتماد الجلسة',
    'message'         => 'قام المعلم باعتماد جلسة التسميع الخاصة بك.',
    'type'            => 'memorization_approved',
    'notifiable_type' => get_class($memorization),
    'notifiable_id'   => $memorization->id,
]);

event(new UserNotificationPushed($notification));
    }

    return redirect()->route('teacher.memorization.index')
        ->with('success', 'تم حفظ جميع سجلات التسميع واعتمادها وإبلاغ الطلاب بنجاح.');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }


}
