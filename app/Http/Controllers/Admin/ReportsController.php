<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class ReportsController extends Controller
{
    public function index(Request $request)
    {
        // مدخلات بسيطة
        $data = $request->validate([
            'q'       => ['nullable','string','max:100'],                 // بحث فوري
            'period'  => ['nullable', Rule::in(['today','this_week','this_month','last_30','custom'])],
            'from'    => ['nullable','date'],
            'to'      => ['nullable','date','after_or_equal:from'],
            'status'  => ['nullable', Rule::in(['all','pending','approved','rejected'])],
        ]);

        $status = $data['status'] ?? 'all';

        // تحويل الفترة المختارة إلى from/to
        [$from,$to] = [null,null];
        $now = Carbon::now();
        switch ($data['period'] ?? 'this_month') {
            case 'today':
                $from = $now->copy()->startOfDay();
                $to   = $now->copy()->endOfDay();
                break;
            case 'this_week':
                $from = $now->copy()->startOfWeek();
                $to   = $now->copy()->endOfWeek();
                break;
            case 'this_month':
                $from = $now->copy()->startOfMonth();
                $to   = $now->copy()->endOfMonth();
                break;
            case 'last_30':
                $from = $now->copy()->subDays(30)->startOfDay();
                $to   = $now->copy()->endOfDay();
                break;
            case 'custom':
                $from = !empty($data['from']) ? Carbon::parse($data['from'])->startOfDay() : null;
                $to   = !empty($data['to'])   ? Carbon::parse($data['to'])->endOfDay()   : null;
                break;
        }

        $reports = Report::query()
            ->with(['teacher:id,name','supervisor:id,name','center:id,name','group:id,name'])
            ->when(($data['q'] ?? null), function($q,$term){
                $q->where(function($qq) use ($term){
                    $qq->where('title','like',"%{$term}%")
                       ->orWhere('body','like', "%{$term}%");
                });
            })
            ->when($status !== 'all', fn($q) => $q->where('status', $status))
            ->when($from, fn($q) => $q->where('submitted_at','>=',$from))
            ->when($to,   fn($q) => $q->where('submitted_at','<=',$to))
            ->latest('submitted_at')
            ->paginate(20)
            ->appends($request->query());

        // عدّادات للتبويبات
        $base = Report::query()
            ->when(($data['q'] ?? null), function($q,$term){
                $q->where(function($qq) use ($term){
                    $qq->where('title','like',"%{$term}%")
                       ->orWhere('body','like', "%{$term}%");
                });
            })
            ->when($from, fn($q) => $q->where('submitted_at','>=',$from))
            ->when($to,   fn($q) => $q->where('submitted_at','<=',$to));

        $counts = [
            'all'      => (clone $base)->count(),
            'pending'  => (clone $base)->where('status','pending')->count(),
            'approved' => (clone $base)->where('status','approved')->count(),
            'rejected' => (clone $base)->where('status','rejected')->count(),
        ];

        // نمرّر فقط ما يلزم
        $filters = [
            'q'      => $data['q'] ?? '',
            'period' => $data['period'] ?? 'this_month',
            'from'   => $request->input('from'),
            'to'     => $request->input('to'),
            'status' => $status,
        ];

        return view('admin.reports.index', compact('reports','counts','filters'));
    }

    public function approve(Report $report)
    {
        $this->authorize('update', $report);
        $report->update(['status'=>'approved','reviewed_at'=>now()]);
        return back()->with('success','تم اعتماد التقرير.');
    }

    public function reject(Report $report, Request $request)
    {
        $this->authorize('update', $report);
        $report->update([
            'status'=>'rejected',
            'reviewed_at'=>now(),
            'review_notes'=>$request->input('review_notes')
        ]);
        return back()->with('success','تم رفض التقرير.');
    }
}
