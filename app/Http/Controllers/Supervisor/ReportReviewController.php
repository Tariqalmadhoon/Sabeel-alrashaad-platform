<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Notifications\ReportReviewed;

class ReportReviewController extends Controller
{
    /**
     * قائمة التقارير:
     * - يَعرض تقارير مركز المشرف فقط إن كان له center_id
     * - إن لم يكن للمشرف center_id، يَعرض الكل (بدون منع)
     * - فلاتر حالة وتواريخ (اختيارية)
     */
    public function index(Request $request)
    {
        $sup = Auth::user();

        $q = Report::with(['teacher','center','group'])
            ->orderByDesc('submitted_at')
            ->orderByDesc('id');

        // فلترة على مركز المشرف فقط إن كان له center_id
        if ($sup && $sup->center_id) {
            $q->where('center_id', (int)$sup->center_id);
        }

        // فلاتر اختيارية
        $status = $request->get('status');
        if (in_array($status, ['pending','approved','rejected'], true)) {
            $q->where('status', $status);
        }
        if ($request->filled('from')) {
            $q->whereDate('submitted_at', '>=', $request->get('from'));
        }
        if ($request->filled('to')) {
            $q->whereDate('submitted_at', '<=', $request->get('to'));
        }

        $reports = $q->paginate(20)->appends($request->query());

        return view('supervisor.reports.index', compact('reports'));
    }

    /**
     * عرض تقرير واحد
     */
    public function show(Report $report)
    {
        $this->ensureOwnCenter($report);
        return view('supervisor.reports.show', compact('report'));
    }

    /**
     * اعتماد تقرير
     */
    public function approve(Request $request, Report $report)
    {
        $this->ensureOwnCenter($report);

        $report->update([
            'status'        => 'approved',
            'supervisor_id' => Auth::id(),
            'reviewed_at'   => now(),
            'review_notes'  => $request->review_notes,
        ]);

        // $report->teacher?->notify(new ReportReviewed($report));

        return back()->with('success','تم اعتماد التقرير.');
    }

    /**
     * رفض تقرير مع ملاحظات
     */
    public function reject(Request $request, Report $report)
    {
        $this->ensureOwnCenter($report);

        $request->validate(['review_notes' => 'required|string|min:5']);

        $report->update([
            'status'        => 'rejected',
            'supervisor_id' => Auth::id(),
            'reviewed_at'   => now(),
            'review_notes'  => $request->review_notes,
        ]);

        // $report->teacher?->notify(new ReportReviewed($report));

        return back()->with('success','تم رفض التقرير مع الملاحظات.');
    }

    /**
     * السماح للمشرف بالوصول إن كان التقرير من مركزه.
     * - إن كان للمشرف center_id: يُسمح فقط للتقارير المطابقة لنفس المركز.
     * - إن لم يكن له center_id: لا نمنع (سماح دائم كما طلبت).
     */
    private function ensureOwnCenter(Report $report): void
    {
        $sup = Auth::user();

        // بدون مستخدم ⇒ منع
        if (!$sup) {
            abort(403, 'غير مصرح لك.');
        }

        // إن كان للمشرف مركز محدد، امنع الوصول للتقارير من مراكز أخرى
        if (!empty($sup->center_id) && (int)$report->center_id !== (int)$sup->center_id) {
            abort(403, 'غير مصرح لك بالوصول إلى هذا التقرير.');
        }

        // إن لم يكن له center_id ⇒ لا نمنع (سماح)
    }
}
