<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\FeaturedNomination;
use App\Models\Group;
use Illuminate\Http\Request;
use App\Models\User; // لجلب الإداريين
use App\Models\Notification;

use App\Events\UserNotificationPushed;


class FeaturedNominationController extends Controller
{

    public function index(Request $request)
    {
        $items = FeaturedNomination::where('teacher_id', auth()->id())
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        return view('teacher.featured_nominations.index', compact('items'));
    }
    public function create(Request $request)
    {
        $teacherId = $request->user()->id;
        $group = Group::with('center:id,name')
            ->where('teacher_id', $teacherId)
            ->first();
        if (!$group) {
            return redirect()->route('teacher.featured_nominations.index')
                ->with('error', 'لا توجد مجموعة مرتبطة بحسابك.');
        }
        $students = $group->students()->get();

        return view('teacher.featured_nominations.create', compact('group', 'students'));
    }

 public function store(Request $request)
{
    $teacher = $request->user();

    $request->validate([
        'student_id' => ['required','integer','exists:users,id'],
        'month'      => ['required','integer','between:1,12'],
        'year'       => ['required','integer','min:2000'],
    ]);

    $nomination = FeaturedNomination::create([
        'teacher_id' => $teacher->id,
        'student_id' => $request->student_id,
        'group_id'   => $request->group_id,
        'center_id'  => $request->center_id,
        'month'      => $request->month,
        'year'       => $request->year,
    ]);

    // ✅ أشعِر كل الإداريين
    $adminIds = User::where('role','admin')->pluck('id');
    foreach ($adminIds as $adminId) {
        $n = Notification::create([
            'user_id'         => $adminId,
            'title'           => 'ترشيح طلاب متميزين',
            'message'         => 'قام المعلم ' . ($teacher->name ?? 'معلّم') . ' برفع قائمة الطلاب المتميزين.',
            'type'            => 'featured_nomination_submitted',
            'notifiable_type' => FeaturedNomination::class,
            'notifiable_id'   => $nomination->id,
        ]);
        event(new UserNotificationPushed($n));
    }

    return redirect()
        ->route('teacher.featured-nominations.index')
        ->with('success','تمت إضافة الطالب المتميز بنجاح ✅ وتم إشعار الإدارة.');
}
    public function edit(Request $request, $id)
    {
        $teacherId = $request->user()->id;
        $item = FeaturedNomination::where('teacher_id', $teacherId)
            ->where('id', $id)
            ->firstOrFail();

        $group = Group::with('center:id,name')
            ->where('teacher_id', $teacherId)
            ->first();
        if (!$group) {
            return redirect()->route('teacher.featured_nominations.index')
                ->with('error', 'لا توجد مجموعة مرتبطة بحسابك.');
        }
        $students = $group->students()->get();

        return view('teacher.featured_nominations.edit', compact('item', 'group', 'students'));
    }
    public function update(Request $request, $id)
    {

        $request->validate([
            'student_id' => ['required', 'integer', 'exists:users,id'],
            'month'      => ['required', 'integer', 'between:1,12'],
            'year'       => ['required', 'integer', 'min:2000'],
        ]);

        $item = FeaturedNomination::where('id', $id)
            ->firstOrFail();

        $item->update([
            'student_id' => $request->student_id,
            'group_id'   => $request->group_id,
            'center_id'  => $request->center_id,
            'month'      => $request->month,
            'year'       => $request->year,
        ]);

        return redirect()->route('teacher.featured-nominations.index')->with('success', 'تم تحديث الطالب المتميز بنجاح ✅');
    }
    public function destroy( $id)
    {

        $item = FeaturedNomination::where('id', $id)
            ->firstOrFail();

        $item->delete();

        return redirect()->route('teacher.featured-nominations.index')->with('success', 'تم حذف الطالب المتميز بنجاح ✅');
    }
}
