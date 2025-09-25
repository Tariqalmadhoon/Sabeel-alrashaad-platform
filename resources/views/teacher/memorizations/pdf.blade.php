<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>تقرير التسميعات</title>
  <style>
    body { font-family: DejaVu Sans, sans-serif; }
    h2 { margin: 0 0 10px; }
    .meta { margin-bottom: 10px; font-size: 12px; }
    table { width: 100%; border-collapse: collapse; font-size: 12px; }
    th, td { border: 1px solid #444; padding: 6px 8px; text-align: center; }
    th { background: #f3f3f3; }
  </style>
</head>
<body>
  <h2>تقرير التسميعات</h2>
  <div class="meta">
    <strong>المعلّم:</strong> {{ $teacher->name }} &nbsp;|&nbsp;
    <strong>التاريخ:</strong> {{ $generated_at->format('Y-m-d H:i') }}
  </div>
  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>الطالب</th>
        <th>المجموعة</th>
        <th>السورة</th>
        <th>من</th>
        <th>إلى</th>
        <th>الحالة</th>
        <th>التقييم</th>
        <th>الملاحظات</th>
        <th>التاريخ</th>
      </tr>
    </thead>
    <tbody>
      @foreach($memorizations as $m)
        <tr>
          <td>{{ $m->id }}</td>
          <td>{{ $m->student?->name }}</td>
          <td>{{ $m->student?->groupsAsStudent->pluck('name')->implode(', ') }}</td>
          <td>{{ $m->surah }}</td>
          <td>{{ $m->from_verse }}</td>
          <td>{{ $m->to_verse }}</td>
          <td>{{ $m->status }}</td>
          <td>{{ $m->evaluation }}</td>
          <td>{{ $m->notes }}</td>
          <td>{{ optional($m->date)->format('Y-m-d') }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
</body>
</html>
