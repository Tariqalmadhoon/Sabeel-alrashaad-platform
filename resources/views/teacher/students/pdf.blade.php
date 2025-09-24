<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تقرير الطلاب</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        h2, h4 { margin: 0 0 10px; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th, td { border: 1px solid #444; padding: 6px 8px; text-align: center; }
        th { background: #f2f2f2; }
        .meta { margin-bottom: 10px; font-size: 12px; }
    </style>
</head>
<body>
    <h2>تقرير الطلاب</h2>
    <div class="meta">
        <strong>المعلّم:</strong> {{ $teacher->name }} &nbsp;|&nbsp;
        <strong>التاريخ:</strong> {{ $generated_at->format('Y-m-d H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>الاسم</th>
                <th>البريد الإلكتروني</th>
                <th>الهاتف</th>
                <th>الجنس</th>
                <th>تاريخ الميلاد</th>
                <th>المجموعة</th>
                <th>تاريخ الالتحاق</th>
            </tr>
        </thead>
        <tbody>
        @forelse($rows as $r)
            <tr>
                <td>{{ $r->id }}</td>
                <td>{{ $r->name }}</td>
                <td>{{ $r->email }}</td>
                <td>{{ $r->phone }}</td>
                <td>{{ $r->gender }}</td>
                <td>{{ $r->birth_date }}</td>
                <td>{{ $r->group_name }}</td>
                <td>{{ $r->enrollment_date }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="8">لا توجد بيانات طلاب.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</body>
</html>
