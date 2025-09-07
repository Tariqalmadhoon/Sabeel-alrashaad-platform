@extends('admin.master')
@section('content')
@section('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4e73df;
            --secondary-color: #6f42c1;
            --success-color: #1cc88a;
            --light-bg: #f8f9fc;
        }

        .channel-container {
            background-color: var(--light-bg);
            font-family: 'Tajawal', sans-serif;
            padding: 20px;
        }

        .channel-header {
            background-color: white;
            padding: 15px 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .channel-card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
            transition: transform 0.3s;
        }

        .channel-card:hover {
            transform: translateY(-5px);
        }

        .channel-card-header {
            background-color: white;
            border-bottom: 1px solid #e3e6f0;
            padding: 15px 20px;
            font-weight: bold;
            border-radius: 8px 8px 0 0 !important;
        }

        .btn-channel-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-channel-primary:hover {
            background-color: #3a5fc8;
            border-color: #3a5fc8;
        }

        .badge-active {
            background-color: var(--success-color);
        }

        .channel-page-title {
            color: #333;
            font-weight: 700;
            margin-bottom: 0;
        }

        .channel-table {
            width: 100%;
        }

        .channel-table th {
            background-color: #f8f9fa;
            font-weight: 600;
        }
    </style>
@endsection

<div class="channel-container">
    <div class="channel-header">
        <h1 class="channel-page-title">إدارة القنوات</h1>
        <a href="{{ route('admin.channel.create') }}"> <button class="btn btn-outline-secondary" data-bs-toggle="modal"
                data-bs-target="#createChannelModal">
                <i class="fas fa-plus-circle"></i> إنشاء قناة جديدة
            </button></a>

    </div>

    <div class="row">

        @foreach ($channels as $channel)
            <div class="col-md-4">
                <div class="card channel-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title">{{ $channel->title }}</h5>
                            <span class="badge bg-success">نشطة</span>
                        </div>
                        <p class="card-text">--</p>
                        <div class="d-flex justify-content-between">
                            <span><i class="fas fa-users"></i>تم انشاءها من قبل : {{ $channel->created_by }}</span>
                            <span><i class="fas fa-calendar"></i>{{ $channel->created_at }}</span>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent">
                        <a href="{{ route('admin.channel.edit', $channel) }}"
                            class="btn btn-sm btn-outline-secondary">ادارة المشاركين</a>
                        <form action="{{ route('admin.channel.destroy', $channel) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('هل أنت متأكد من حذف القناة وكل رسائلها ومشاركيها؟');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">حذف</button>
                        </form>

                    </div>
                </div>
            </div>
        @endforeach


    </div>

    <div class="card mt-4">
        <div class="channel-card-header">
            <h5 class="mb-0">القنوات الحديثة</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover channel-table">
                    <thead>
                        <tr>
                            <th>اسم القناة</th>
                            <th>النوع</th>
                            <th>عدد المشاركين</th>
                            <th>تاريخ الإنشاء</th>
                            <th>الحالة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($channels as $channel)
                            <tr>
                                <td>{{ $channel->title }}</td>
                                <td>{{ $channel->type }}</td>
                                <td>-</td>
                                <td>{{ $channel->created_at }}</td>
                                <td><span class="badge bg-success">نشطة</span></td>
                                <td>
                                    <a href="{{ route('admin.channel.edit', $channel) }}"
                                        class="btn btn-sm btn-outline-secondary">ادارة المشاركين</a>
                                    <form action="{{ route('admin.channel.destroy', $channel) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('هل أنت متأكد من حذف القناة وكل رسائلها ومشاركيها؟');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">حذف</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal إنشاء قناة جديدة -->
<div class="modal fade" id="createChannelModal" tabindex="-1" aria-labelledby="createChannelModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createChannelModalLabel">إنشاء قناة جديدة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="createChannelForm">
                    <div class="mb-3">
                        <label for="channelName" class="form-label">اسم القناة</label>
                        <input type="text" class="form-control" id="channelName" required>
                    </div>
                    <div class="mb-3">
                        <label for="channelDescription" class="form-label">وصف القناة</label>
                        <textarea class="form-control" id="channelDescription" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="channelType" class="form-label">نوع القناة</label>
                        <select class="form-select" id="channelType">
                            <option value="public">عامة</option>
                            <option value="private">خاصة</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="channelParticipants" class="form-label">إضافة مشاركين</label>
                        <select class="form-select" id="channelParticipants" multiple>
                            <option value="user1">محمد أحمد</option>
                            <option value="user2">فاطمة عبدالله</option>
                            <option value="user3">علي حسن</option>
                            <option value="user4">سارة خالد</option>
                            <option value="user5">أحمد علي</option>
                        </select>
                        <div class="form-text">اضغط على Ctrl لتحديد أكثر من مشارك</div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-channel-primary">إنشاء القناة</button>
            </div>
        </div>
    </div>
</div>

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // يمكنك إضافة أي دالة JavaScript إضافية هنا
            console.log("صفحة إدارة القنوات جاهزة للاستخدام");

            // مثال على إضافة وظيفة لحفظ القناة
            document.querySelector('.btn-channel-primary').addEventListener('click', function() {
                const channelName = document.getElementById('channelName').value;
                const channelDescription = document.getElementById('channelDescription').value;
                const channelType = document.getElementById('channelType').value;

                if (!channelName) {
                    alert('يرجى إدخال اسم القناة');
                    return;
                }

                // هنا يمكنك إضافة كود Ajax لإرسال البيانات إلى الخادم
                console.log('إنشاء قناة جديدة:', {
                    name: channelName,
                    description: channelDescription,
                    type: channelType
                });

                // إغلاق النافذة المنبثقة بعد الحفظ
                var modal = bootstrap.Modal.getInstance(document.getElementById('createChannelModal'));
                modal.hide();

                // إظهار رسالة نجاح
                alert('تم إنشاء القناة بنجاح!');
            });
        });
    </script>
@endsection
@endsection
