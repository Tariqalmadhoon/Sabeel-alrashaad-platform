<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مجموعات المعلمين</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            direction: rtl;
            text-align: right;
            padding: 20px;
            margin: 0;
            background-color: #f8f9fa;
        }
        h2 {
            text-align: center;
            color: #4CAF50;
            margin-bottom: 20px;
            font-size: 24px;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: center;
        }
        th {
            background-color: #4CAF50;
            color: white;
            font-size: 16px;
        }
        td {
            color: #333;
            font-size: 14px;
        }
        td:first-child {
            width: 20%;
        }
        td:nth-child(2) {
            width: 20%;
        }
        td:nth-child(3) {
            width: 20%;
        }
        td:nth-child(4), td:nth-child(5), td:nth-child(6) {
            width: 10%;
        }
        td:nth-child(7) {
            width: 15%;
        }
        td:last-child {
            width: 15%;
        }
        .days-column {
            word-wrap: break-word;
            white-space: normal;
            text-overflow: ellipsis;
            max-width: 120px;
        }
        /* تحسين المظهر في حالة وجود بيانات طويلة */
        .days-column span {
            display: inline-block;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #ddd;
        }
    </style>
</head>
<body>

    <h2>مجموعات المعلمين</h2>

    <table>
        <thead>
            <tr>
                <th>اسم المجموعة</th>
                <th>اسم المركز</th>
                <th>اسم المعلم</th>
                <th>المستوى</th>
                <th>وقت البدء</th>
                <th>وقت الانتهاء</th>
                <th>الأيام</th>
                <th>تاريخ الإنشاء</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($groups as $group)
            <tr>
                <td>{{ $group->name }}</td>
                <td>{{ $group->center->name }}</td>
                <td>{{ $group->teacher->name }}</td>
                <td>{{ $group->level }}</td>
                <td>{{ $group->start_time }}</td>
                <td>{{ $group->end_time }}</td>
                <td class="days-column">
                    <span>{{ implode(', ', explode(',', $group->days)) }}</span>
                </td>
                <td>{{ $group->created_at->format('Y-m-d H:i:s') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
