<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<style>
@font-face{
  font-family:'naskh';
  src:url('file:///C:/xampp/htdocs/Sabeel-Al-Rashaad2025/public/fonts/NotoNaskhArabic-Regular.ttf') format('truetype');
  font-weight:normal; font-style:normal;
}
@font-face{
  font-family:'naskh';
  src:url('file:///C:/xampp/htdocs/Sabeel-Al-Rashaad2025/public/fonts/NotoNaskhArabic-Regular.ttf') format('truetype'); /* أو Bold لو عندك ملفه */
  font-weight:bold; font-style:normal;
}
*{ box-sizing:border-box; font-family:'naskh'; -webkit-print-color-adjust:exact; }
body{ direction:rtl; text-align:right; margin:0; color:#111; }
.wrapper{ padding:8px 12px; }
h3{ text-align:center; margin:0 0 10px; font-size:18px; }
table{ width:100%; border-collapse:collapse; table-layout:fixed; border:1px solid #ddd; }
thead th{ background:#169e51; color:#fff; padding:8px; font-size:13px; }
tbody td{ border:1px solid #eee; padding:6px 8px; font-size:12px; line-height:1.8; }
td:nth-child(1),td:nth-child(2),td:nth-child(3),td:nth-child(4),
td:nth-child(6),td:nth-child(7){ white-space:nowrap; }
.badge{ padding:2px 6px; border-radius:4px; font-size:11px; }
.bg-success{ background:#28a745; color:#fff; }
.bg-danger{  background:#dc3545; color:#fff; }
@page{ margin:16px 12px; }
tr{ page-break-inside:avoid; }
</style>
</head>
<body>
<div class="wrapper">
  <h3>قائمة المجموعات</h3>
  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>اسم المجموعة</th>
        <th>المركز</th>
        <th>المعلم</th>
        <th>المستوى</th>
        <th>وقت البدء</th>
        <th>وقت الانتهاء</th>
        <th>الأيام</th>
        <th>أُنشئت في</th>
        <th>آخر تعديل</th>
      </tr>
    </thead>
    <tbody>
      @foreach($groups as $g)
      <tr>
        <td>{{ $g->id }}</td>
        <td>{{ $g->name }}</td>
        <td>{{ optional($g->center)->name }}</td>
        <td>{{ optional($g->teacher)->name }}</td>
        <td>{{ $g->level }}</td>
        <td><span class="badge bg-success">{{ $g->start_time }}</span></td>
        <td><span class="badge bg-danger">{{ $g->end_time }}</span></td>
      @php
    // يدعم صيغة string "sat,sun,mon" أو عربي "السبت,الأحد" أو JSON ["sat","sun"]
    $raw = $g->days;

    $list = collect(
        is_array($raw) ? $raw
        : (Str::startsWith(trim($raw), '[') ? json_decode($raw, true) : explode(',', (string)$raw))
    )->map(fn($d)=>trim($d));

    // خرائط الاختصارات إلى عربي
    $map = [
        'sat'=>'السبت','sun'=>'الأحد','mon'=>'الاثنين','tue'=>'الثلاثاء',
        'wed'=>'الأربعاء','thu'=>'الخميس','fri'=>'الجمعة',
    ];

    // طبّق الترجمة إن كانت إنجليزي، واترك العربي كما هو
    $list = $list->map(fn($d)=>$map[strtolower($d)] ?? $d);

    // ترتيب الأسبوع (السبت → الجمعة)
    $order = array_values($map);
    $list = $list->unique()->sortBy(fn($d)=> array_search($d, $order))->values();
@endphp

<td class="days">
  <div class="days-wrap">
    @foreach($list as $d)
      <span class="chip">{{ $d }}</span>
    @endforeach
  </div>
</td>

        <td>{{ optional($g->created_at)->format('Y-m-d H:i') }}</td>
        <td>{{ optional($g->updated_at)->diffForHumans() }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
</body>
</html>
