<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users List</title>
</head>
<body>
    <h1>قائمة المستخدمين</h1>
    <table border="1" cellpadding="5" cellspacing="0" style="width: 100%; text-align: center;">
        <thead>
            <tr>
                <th>الاسم</th>
                <th>البريد الإلكتروني</th>
                <th>الدور</th>
                <th>الجنس</th>
                <th>الهاتف</th>
                <th>تاريخ الميلاد</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->role }}</td>
                    <td>{{ $user->gender == 'male' ? 'ذكر' : 'أنثى' }}</td>
                    <td>{{ $user->phone }}</td>
                    <td>{{ \Carbon\Carbon::parse($user->birth_date)->format('d/m/Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
