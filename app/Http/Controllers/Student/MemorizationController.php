<?php

namespace App\Http\Controllers\student;

use App\Models\Memorization;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MemorizationController extends Controller
{

  public function index(Request $request)
    {
        $student  = auth()->user();

        // الاستعلام الأساسي
        $allQuery = Memorization::where('student_id', $student->id);

        // نسخة للفلاتر
        $query = (clone $allQuery);

        // فلاتر اختيارية (عدّل أسماء الحقول حسب جدولك)
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($s) use ($q) {
                $s->where('surah_name', 'like', "%{$q}%")     // إن كان لديك عمود اسم السورة
                  ->orWhere('juz', 'like', "%{$q}%")          // إن كان لديك عمود الجزء
                  ->orWhere('notes', 'like', "%{$q}%");       // إن كان لديك عمود ملاحظات
            });
        }

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        // ترتيب وحدّ الصفحة
        $memorizations = $query->latest()->paginate(12)->withQueryString();

        // إحصاءات سريعة
        $stats = [
            'total'       => (clone $allQuery)->count(),
            'this_month'  => (clone $allQuery)
                                ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
                                ->count(),
            'last_7_days' => (clone $allQuery)->where('created_at', '>=', now()->subDays(7))->count(),
        ];

        // قيم الحالات المتاحة (إن وُجدت)
        $statuses = (clone $allQuery)->select('status')->distinct()->pluck('status')->filter()->values();

        return view('student.memorizations', compact('memorizations', 'stats', 'statuses'));
    }

}
