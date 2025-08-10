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
            <div>تقرير: قائمة المراكز</div>
            <div>{{ now()->format('Y-m-d H:i') }}</div>
        </div>

        <h3 class="title">قائمة المراكز</h3>

        <table class="table">
            <colgroup>
                <col>
                <col>
                <col>
                <col>
                <col>
                <col>
                <col>
                <col>
                <col>
                <col>
                <col>
            </colgroup>
            <thead>
                <tr>
                    <th>الرقم</th>
                    <th>الاسم</th>
                    <th>المشرف</th>
                    <th>الموقع</th>
                    <th>الوصف</th>
                    <th>رقم التواصل</th>
                    <th>البريد الإلكتروني</th>
                    <th>الافتتاح</th>
                    <th>الإغلاق</th>
                    <th>أنشئ في</th>
                    <th>آخر تحديث</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($centers as $c)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $c->name }}</td>
                        <td>{{ optional($c->supervisor)->name ?? 'لا يوجد مشرف' }}</td>
                        <td>{{ $c->location }}</td>
                        <td class="desc">{{ $c->description }}</td>
                        <td>{{ $c->contact_phone }}</td>
                        <td class="email">{{ $c->contact_email }}</td>
                        <td><span class="badge bg-success">{{ $c->opening_time }}</span></td>
                        <td><span class="badge bg-danger">{{ $c->closing_time }}</span></td>
                        <td>{{ optional($c->created_at)->format('Y-m-d H:i') }}</td>
                        <td>{{ optional($c->updated_at)->diffForHumans() }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>

</html>
