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
use Illuminate\Support\Facades\Validator;




use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use niklasravnsborg\LaravelPdf\Facades\Pdf;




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
    $teacher   = Auth::user();            // مو Auth::user('role','teacher')
    $teacherId = auth()->id();

    $students = User::where('role', 'student')
        ->whereHas('groupsAsStudent', fn($q)=>$q->where('teacher_id', $teacherId))
        ->with('groupsAsStudent')
        ->orderBy('name')
        ->get();

    $groups = $teacher->groups;

    return view('teacher.memorizations.create', compact('students','groups','teacher'));
}

public function store(Request $request)
{
    $teacherId = auth()->id();

    $raw = $request->input('data', []);

    $rows = collect($raw)
        ->map(fn($r) => (array) $r)
        ->map(function ($r) {
            foreach ($r as $k => $v) {
                if (is_string($v)) $r[$k] = trim($v);
            }
            return $r;
        })
        ->filter(function ($r) {
            // اعتبر الصف “معبّى” فقط إذا وُجد أحد هذه الحقول (التقييم لا يحتسب)
            return !empty($r['surah'])
                || !empty($r['from_verse'])
                || !empty($r['to_verse'])
                || !empty($r['status'])
                || !empty($r['date'])
                || !empty($r['notes']);
        })
        ->values()
        ->all();

    if (empty($rows)) {
        return back()->withErrors(['data' => 'لم يتم إدخال أي سجل.'])->withInput();
    }

    // قيّد الطلاب على طلاب هذا المعلّم
    $allowedStudentIds = User::where('role','student')
        ->whereHas('groupsAsStudent', fn($q)=>$q->where('teacher_id',$teacherId))
        ->pluck('id')->toArray();

    foreach ($rows as $row) {
        Validator::make($row, [
            'student_id' => 'required|integer|in:'.implode(',', $allowedStudentIds),
            'surah'      => 'required|string',
            'from_verse' => 'required|integer|min:1',
            'to_verse'   => 'required|integer|min:1|gte:from_verse',
            'status'     => 'required|in:new,memorized',
            'evaluation' => 'nullable|in:weak,good,verygood,excellent', // صارت اختيارية
            'notes'      => 'nullable|string',
            'date'       => 'nullable|date',
        ], [], [
            'student_id' => "الطالب",
            'surah'      => "السورة",
            'from_verse' => "من الآية",
            'to_verse'   => "إلى الآية",
            'status'     => "الحالة",
            'evaluation' => "التقييم",
            'date'       => "التاريخ",
        ])->validate();

        $memorization = Memorization::create([
            'student_id' => (int) $row['student_id'],
            'teacher_id' => $teacherId,
            'surah'      => $row['surah'],
            'from_verse' => (int) $row['from_verse'],
            'to_verse'   => (int) $row['to_verse'],
            'status'     => $row['status'],
            'evaluation' => $row['evaluation'] ?? null,
            'notes'      => $row['notes'] ?? null,
            'date'       => $row['date'] ?? now(),
        ]);

        // إشعار الطالب (كما هو عندك)
        $notification = Notification::create([
            'user_id'         => $memorization->student_id,
            'title'           => 'تم اعتماد الجلسة',
            'message'         => 'قام المعلم باعتماد جلسة التسميع الخاصة بك.',
            'type'            => 'memorization_approved',
            'notifiable_type' => get_class($memorization),
            'notifiable_id'   => $memorization->id,
        ]);
        event(new UserNotificationPushed($notification));
    }

    return redirect()->route('teacher.memorization.index')
        ->with('success', 'تم حفظ سجلات التسميع بنجاح.');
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
// ========== Edit ==========
public function edit(string $id)
{
    $teacherId = auth()->id();

    $memorization = Memorization::where('teacher_id', $teacherId)
        ->with('student.groupsAsStudent')
        ->findOrFail($id);

    // قائمة الطلاب التابعة لهذا المعلّم فقط (لو بدك تغيّر الطالب)
    $students = User::where('role','student')
        ->whereHas('groupsAsStudent', fn($q)=>$q->where('teacher_id',$teacherId))
        ->orderBy('name')->get();

    return view('teacher.memorizations.edit', compact('memorization','students'));
}

// ========== Update ==========
public function update(Request $request, string $id)
{
    $teacherId = auth()->id();

    $memorization = Memorization::where('teacher_id',$teacherId)->findOrFail($id);

    $data = $request->validate([
        'student_id' => 'prohibited',
        'surah'      => 'required|string',
        'from_verse' => 'required|integer',
        'to_verse'   => 'required|integer|gte:from_verse',
        'status'     => 'required|string',
        'evaluation' => 'required|string',
        'notes'      => 'nullable|string',
        'date'       => 'prohibited',
    ]);

    // الطالب يجب أن يكون ضمن مجموعات هذا المعلّم
    $allowed = User::where('role','student')
        ->whereHas('groupsAsStudent', fn($q)=>$q->where('teacher_id',$teacherId))
        ->where('id', $memorization->student_id)
        ->exists();

    if (!$allowed) {
        return back()->withErrors(['student_id'=>'الطالب غير تابع لمجموعات هذا المعلّم.']);
    }

    $memorization->update([
        'surah'      => $data['surah'],
        'from_verse' => $data['from_verse'],
        'to_verse'   => $data['to_verse'],
        'status'     => $data['status'],
        'evaluation' => $data['evaluation'],
        'notes'      => $data['notes'] ?? null,
     ]);

    return redirect()->route('teacher.memorization.index')->with('success','تم تعديل السجل بنجاح.');
}

// ========== Destroy ==========
public function destroy(string $id)
{
    $teacherId = auth()->id();

    $memorization = Memorization::where('teacher_id',$teacherId)->findOrFail($id);
    $memorization->delete();

    return redirect()->route('teacher.memorization.index')->with('success','تم حذف السجل بنجاح.');
}

// ========== Export Excel ==========
public function exportExcel(Request $request)
{
    $teacherId = auth()->id();

    $memorizations = Memorization::with(['student.groupsAsStudent'])
        ->where('teacher_id', $teacherId)
        ->orderByDesc('date') // غيّر لو عمودك مختلف
        ->get();

    $rows = $memorizations->map(function ($m) {
        return [
            'ID'         => $m->id,
            'Student'    => $m->student?->name,
            'Groups'     => $m->student?->groupsAsStudent->pluck('name')->implode(', '),
            'Surah'      => $m->surah,
            'From'       => $m->from_verse,
            'To'         => $m->to_verse,
            'Status'     => $m->status,
            'Evaluation' => $m->evaluation,
            'Notes'      => $m->notes,
            'Date'       => optional($m->date)->format('Y-m-d'),
            'Created At' => optional($m->created_at)->format('Y-m-d H:i'),
        ];
    });

    // Export class خفيف داخل closure (بدون إنشاء ملف مستقل)
    $export = new class($rows) implements \Maatwebsite\Excel\Concerns\FromCollection, \Maatwebsite\Excel\Concerns\WithHeadings, \Maatwebsite\Excel\Concerns\ShouldAutoSize {
        public function __construct(private $rows) {}
        public function collection() { return $this->rows; }
        public function headings(): array {
            return ['ID','Student','Groups','Surah','From','To','Status','Evaluation','Notes','Date','Created At'];
        }
    };

    return Excel::download($export, 'memorizations_'.now()->format('Ymd_His').'.xlsx');
}

// ========== Export PDF ==========
public function exportPdf(Request $request)
{
    $teacherId = auth()->id();

    $memorizations = Memorization::with(['student.groupsAsStudent'])
        ->where('teacher_id', $teacherId)
        ->orderByDesc('date')
        ->get();

    $pdf = Pdf::loadView(
        'teacher.memorizations.pdf',
        ['memorizations' => $memorizations, 'teacher'=>auth()->user(), 'generated_at'=>now()],
        [],
        [
            'format'           => 'A4',
            'orientation'      => 'L',
            'mode'             => 'utf-8',
            'autoScriptToLang' => true,
            'autoLangToFont'   => true,
            'default_font'     => 'dejavusans',
            'margin_top'       => 8,'margin_right'=>8,'margin_bottom'=>8,'margin_left'=>8,
        ]
    );

    return $pdf->download('memorizations_'.now()->format('Ymd_His').'.pdf');
}

}
