<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <style>
        html,
        body {
            margin: 0;
            padding: 0;
            direction: rtl;
            unicode-bidi: embed;
            text-align: right;
            font-family: 'amiri', sans-serif;
            font-size: 13px;
            color: #111;
        }

        .title {
            font-size: 18px;
            font-weight: 700;
            text-align: center;
            margin: 0 0 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        th,
        td {
            padding: 8px 10px;
            border: 1px solid #d9e7da;
            line-height: 1.6;
        }

        /* رأس الجدول – أخضر فاتح وحدود خضراء ناعمة */
        thead th {
            background: #4CAF50;
            /* لون الخلفية */
            color: #fafafa;
            /* نص أخضر غامق بسيط */
            border-color: #c8e6c9;
            /* نفس تون الخلفية */
            font-weight: 600;
        }

        /* صفوف الجسم */
        tbody td {
            background: #fff;
        }

        tbody tr:nth-child(odd) td {
            background: #fafafa;
        }

        /* زيبرا خفيفة */

        /* شارات الحالة */
        .badge {
            display: inline-block;
            min-width: 48px;
            padding: 2px 8px;
            border-radius: 4px;
            text-align: center;
            font-weight: 600;
            font-size: 12px;
        }

        .bg-success {
            background: #4CAF50;
            color: #fff;
            border: 1px solid #43A047;
        }

        /* أخضر */
        .bg-danger {
            background: #E53935;
            color: #fff;
            border: 1px solid #D32F2F;
        }

        /* أحمر */

        /* أعمدة تحتاج LTR */
        .ltr {
            direction: ltr;
            unicode-bidi: embed;
            text-align: left;
        }
    </style>

</head>

<body>
    <div class="wrapper">
        <div class="meta">
            <div>تقرير: قائمة التسميع</div>
            <br>
            <div style="color: red">{{ now()->format('Y-m-d H:i') }}</div>
        </div>

        <h3 class="title">قائمة التسميع</h3>

        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>الطالب</th>
                    <th>المعلم</th>
                    <th>السورة</th>
                    <th>من آية</th>
                    <th>إلى آية</th>
                    <th>الحالة</th>
                    <th>التقييم</th>
                    <th>الملاحظات</th>
                    <th>التاريخ</th>
                    <th>أنشئ في</th>

                </tr>
            </thead>
            <tbody>
                @forelse($memorizations as $memorization)
                    <tr>
                        <td>{{ $loop->index + 1 }}</td>
                        <td>{{ $memorization->student->name ?? '—' }}</td>
                        <td>{{ $memorization->teacher->name ?? '—' }}</td>
                        <td>{{ $memorization->surah }}</td>
                        <td>{{ $memorization->from_verse }}</td>
                        <td>{{ $memorization->to_verse }}</td>
                        <td>{{ $memorization->status }}</td>
                        <td>{{ $memorization->evaluation }}</td>
                        <td>{{ Str::limit($memorization->notes ?? 'لاتوجد ملاحظات', 30) }}</td>
                        <td>{{ $memorization->date }}</td>
                        <td>{{ \Carbon\Carbon::parse($memorization->created_at)->format('Y-m-d H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="12">لا توجد تسميعات حالياً.</td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>
