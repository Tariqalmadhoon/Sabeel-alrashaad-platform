<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <style>
    /* mPDF/DomPDF-friendly CSS */
    @page {
      margin: 28mm 15mm 20mm;
      header: html_header;
      footer: html_footer;
    }
    body { font-family: "DejaVu Sans", sans-serif; font-size: 12px; color: #222; }

    .title-bar {
      background: #0ea5e9; /* سماوي لطيف */
      color: #fff;
      padding: 10px 14px;
      border-radius: 8px;
      text-align: center;
      font-size: 16px;
      margin-bottom: 10px;
    }

    .meta {
      margin: 6px 0 12px;
      font-size: 11px;
      color: #555;
      display: flex;
      justify-content: space-between;
    }

    table { width: 100%; border-collapse: collapse; }
    th, td { padding: 8px 10px; border-bottom: 1px solid #e5e7eb; }
    th {
      background: #f3f4f6;
      font-weight: bold;
      font-size: 12px;
      text-align: center;
      border-top: 1px solid #e5e7eb;
    }
    tbody tr:nth-child(odd) { background: #fafafa; }
    tbody tr:hover { background: #f1f5f9; } /* يعمل في عرض المتصفح؛ لا يؤثر على الطباعة */

    .text-center { text-align: center; }
    .text-left   { text-align: left; }
    .text-right  { text-align: right; }

    .badge {
      display: inline-block;
      padding: 2px 8px;
      border-radius: 999px;
      font-size: 11px;
      line-height: 1.6;
      color: #fff;
    }
    .badge-male   { background: #2563eb; }  /* أزرق */
    .badge-female { background: #db2777; }  /* وردي */
    .muted { color: #6b7280; }

    .totals {
      margin-top: 8px;
      font-size: 11px;
      color: #374151;
    }

    /* شعار في الرأس (اختياري) */
    .brand {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .brand img { width: 26px; height: 26px; object-fit: contain; }
    .brand .name { font-weight: bold; font-size: 12px; }
  </style>
</head>
<body>

  {{-- رأس المطبوع (mPDF) --}}
  <htmlpageheader name="header">
    <div class="brand">
      @php
        $logo = public_path('logo.png'); // ضع شعارك في public/logo.png
      @endphp
      @if (file_exists($logo))
        <img src="{{ $logo }}" alt="Logo">
      @endif
      <div class="name">
        {{ auth()->user()->center->name ?? 'المركز' }} — تقرير المعلمين
      </div>
      <div style="margin-inline-start:auto; font-size:11px; color:#555;">
        {{ now()->format('Y/m/d H:i') }}
      </div>
    </div>
  </htmlpageheader>

  {{-- تذييل (mPDF) --}}
  <htmlpagefooter name="footer">
    <div style="text-align:center; font-size:11px; color:#6b7280;">
      صفحة {PAGENO} من {nbpg}
    </div>
  </htmlpagefooter>

  <div class="title-bar">قائمة المعلمين في المركز</div>

  <div class="meta">
    <div>المركز: <strong>{{ auth()->user()->center->name ?? '—' }}</strong></div>
    <div>المشرف: <strong>{{ auth()->user()->name }}</strong></div>
  </div>

  <table>
    <thead>
      <tr>
        <th style="width:5%">#</th>
        <th style="width:18%">الاسم</th>
        <th style="width:22%">البريد</th>
        <th style="width:15%">رقم الهوية</th>
        <th style="width:14%">الهاتف</th>
        <th style="width:10%">الجنس</th>
        <th style="width:16%">تاريخ الميلاد</th>
      </tr>
    </thead>
    <tbody>
      @forelse($teachers as $t)
        <tr>
          <td class="text-center">{{ $t->id }}</td>
          <td>{{ $t->name }}</td>
          <td class="text-left">{{ $t->email }}</td>
          <td>{{ $t->identity_number ?? '—' }}</td>
          <td>{{ $t->phone ?? '—' }}</td>
          <td class="text-center">
            @php $isMale = ($t->gender === 'male' || $t->gender === 'ذكر'); @endphp
            <span class="badge {{ $isMale ? 'badge-male' : 'badge-female' }}">
              {{ $isMale ? 'ذكر' : 'أنثى' }}
            </span>
          </td>
          <td class="text-center">
            {{ $t->birth_date ? \Carbon\Carbon::parse($t->birth_date)->format('d/m/Y') : '—' }}
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="7" class="text-center muted">لا توجد بيانات لعرضها.</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  <div class="totals">
    الإجمالي: <strong>{{ $teachers->count() }}</strong> معلم/ـة
  </div>

</body>
</html>
