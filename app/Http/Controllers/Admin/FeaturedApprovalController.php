<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FeaturedNomination;
use Illuminate\Http\Request;
use App\Models\Notification;
use App\Events\UserNotificationPushed;
use Illuminate\Support\Facades\DB;

class FeaturedApprovalController extends Controller
{
     public function index(Request $request)
    {
        $status = $request->get('status','pending');

        $items = FeaturedNomination::with(['student:id,name','group:id,name','center:id,name'])
            ->orderByDesc('year')->orderByDesc('month')
            ->get();

        return view('admin.featured_nominations.index', compact('items','status'));
    }


   public function publish($id)
{
    $nom = FeaturedNomination::with([
        'student:id,name',
        'group:id,name,teacher_id',
        'center:id,name',
    ])->findOrFail($id);

    DB::transaction(function () use ($nom) {
        // 1) تحديث حالة الترشيح
        $nom->update([
            'status'       => 'published',
            'published_at' => now(),
        ]);

        // 2) معرّف المعلّم (صاحب المجموعة)
        $teacherId = optional($nom->group)->teacher_id;

        if ($teacherId) {
            // 3) إنشاء إشعار للمعلّم
            $notification = Notification::create([
                'user_id'         => $teacherId,
                'title'           => 'تم اعتماد ترشيح طالبك',
                'message'         => 'تم نشر ترشيح الطالب ' . ($nom->student->name ?? '—')
                                    . ' لشهر ' . $nom->month . '/' . $nom->year
                                    . ' في مركز ' . ($nom->center->name ?? '—') . '.',
                'type'            => 'featured_nomination_published',
                'notifiable_type' => \App\Models\FeaturedNomination::class,
                'notifiable_id'   => $nom->id,
                // اختياري: لو في صفحة عند المعلّم لمراجعة الترشيحات
                // 'url'          => route('teacher.featured-nominations.show', $nom->id),
            ]);

            // 4) بثّ الإشعار realtime على user.{id} بنفس الحدث اللي عندك
            event(new UserNotificationPushed($notification));
        }
    });

    return back()->with('success', 'تم النشر بنجاح.');
}


    public function destroy($id)
    {
        $nom = FeaturedNomination::findOrFail($id);

        $nom->delete();
        return back()->with('success','تم الحذف.');
    }
}
