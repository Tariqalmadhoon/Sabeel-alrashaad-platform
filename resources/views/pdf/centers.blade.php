<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<style>
/* ثبّت الخط المحلي (بدون Bold حالياً) */
@font-face{
  font-family:'naskh';
  src:url('file:///C:/xampp/htdocs/Sabeel-Al-Rashaad2025/public/fonts/NotoNaskhArabic-Regular.ttf') format('truetype');
  font-weight:normal; font-style:normal;
}
/* لو عندك ملف Bold فعلاً بدّل السطر تحت للـ Bold بدل Regular */
@font-face{
  font-family:'naskh';
  src:url('file:///C:/xampp/htdocs/Sabeel-Al-Rashaad2025/public/fonts/NotoNaskhArabic-Regular.ttf') format('truetype');
  font-weight:bold; font-style:normal;
}

*{ box-sizing:border-box; font-family:'naskh'; -webkit-print-color-adjust: exact; }
body{ direction:rtl; text-align:right; margin:0; color:#111; }
.wrapper{ padding:8px 12px; }

h3{ text-align:center; margin:0 0 10px; font-size:18px; }

table{ width:100%; border-collapse:collapse; table-layout:fixed; border:1px solid #ccc; }
thead th{
  /* خلي العنوان يظهر أكيد */
  background:#e8f5e9;  /* أخضر فاتح بدل أخضر غامق */
  color:#222;
  font-weight:600;     /* ولو لسه، جرّب normal */
  font-size:13px;
  padding:8px 10px;
  border:1px solid #b6dfbe;
  line-height:1.6;
}
tbody td{
  border:1px solid #eee; padding:6px 8px; font-size:12px; line-height:1.8;
  word-break:normal; overflow-wrap:normal; hyphens:none;
}
tbody tr:nth-child(odd){ background:#fafafa; }

.badge{ padding:2px 6px; border-radius:4px; font-size:11px; }
.bg-success{ background:#28a745; color:#fff; }
.bg-danger{  background:#dc3545; color:#fff; }

/* عرض أعمدة مبدئي (اختياري) */
td:nth-child(1),td:nth-child(2),td:nth-child(3),td:nth-child(4),
td:nth-child(6),td:nth-child(8),td:nth-child(9),td:nth-child(10){ white-space:nowrap; }
td.desc{ white-space:normal; word-break:break-word; }
td.email{ white-space:normal; word-break:break-all; }

@page{ margin:16px 12px; }
tr{ page-break-inside:avoid; }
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
        <col><col><col><col><col><col><col><col><col><col><col>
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
        @foreach($centers as $c)
        <tr>
          <td>{{ $c->id }}</td>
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
