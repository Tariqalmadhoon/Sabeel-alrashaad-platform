<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
   <style>
  html,body{
    margin:0; padding:0;
    direction: rtl; unicode-bidi: embed; text-align: right;
    font-family: 'amiri', sans-serif; font-size: 13px; color:#111;
  }

  .title{ font-size:18px; font-weight:700; text-align:center; margin:0 0 8px; }

  table{ width:100%; border-collapse: collapse; table-layout: fixed; }
  th, td{ padding:8px 10px; border:1px solid #d9e7da; line-height:1.6; }

  /* رأس الجدول – أخضر فاتح وحدود خضراء ناعمة */
  thead th{
    background:#4CAF50;         /* لون الخلفية */
    color:#fafafa;               /* نص أخضر غامق بسيط */
    border-color:#c8e6c9;        /* نفس تون الخلفية */
    font-weight:600;
  }

  /* صفوف الجسم */
  tbody td{ background:#fff; }
  tbody tr:nth-child(odd) td{ background:#fafafa; }  /* زيبرا خفيفة */

  /* شارات الحالة */
  .badge{ display:inline-block; min-width:48px; padding:2px 8px; border-radius:4px; text-align:center; font-weight:600; font-size:12px; }
  .bg-success{ background:#4CAF50; color:#fff; border:1px solid #43A047; } /* أخضر */
  .bg-danger{  background:#E53935; color:#fff; border:1px solid #D32F2F; } /* أحمر */

  /* أعمدة تحتاج LTR */
  .ltr{ direction:ltr; unicode-bidi: embed; text-align:left; }
</style>

</head>

<body>
    <div class="wrapper">
         <div class="meta">
            <div>تقرير: قائمة المجموعات</div>
            <div>{{ now()->format('Y-m-d H:i') }}</div>
        </div>
                <h3 class="title">قائمة المجموعات</h3>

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
                @foreach ($groups as $g)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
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
                                is_array($raw)
                                    ? $raw
                                    : (Str::startsWith(trim($raw), '[')
                                        ? json_decode($raw, true)
                                        : explode(',', (string) $raw)),
                            )->map(fn($d) => trim($d));

                            // خرائط الاختصارات إلى عربي
                            $map = [
                                'sat' => 'السبت',
                                'sun' => 'الأحد',
                                'mon' => 'الاثنين',
                                'tue' => 'الثلاثاء',
                                'wed' => 'الأربعاء',
                                'thu' => 'الخميس',
                                'fri' => 'الجمعة',
                            ];

                            // طبّق الترجمة إن كانت إنجليزي، واترك العربي كما هو
                            $list = $list->map(fn($d) => $map[strtolower($d)] ?? $d);

                            // ترتيب الأسبوع (السبت → الجمعة)
                            $order = array_values($map);
                            $list = $list->unique()->sortBy(fn($d) => array_search($d, $order))->values();
                        @endphp

                        <td class="days">
                            <div class="days-wrap">
                                @foreach ($list as $d)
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
