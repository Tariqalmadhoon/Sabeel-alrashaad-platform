@extends('admin.master')
@section('title','آخر الأخبار')

@section('content')
<div class="container-fluid" dir="rtl" style="font-family: 'Tajawal', sans-serif;">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-megaphone me-2"></i> آخر الأخبار</h4>

    <div class="d-flex gap-2">
      <form method="get" class="d-flex">
        <input name="search" value="{{ request('search') }}" class="form-control" placeholder="ابحث بالعنوان/الملخص">
        <button class="btn btn-outline-secondary ms-2">بحث</button>
      </form>
      <a href="{{ route('admin.news.create') }}" class="btn btn-success">
        <i class="bi bi-plus-circle me-1"></i> إضافة خبر
      </a>
    </div>
  </div>

  @if(session('ok')) <div class="alert alert-success">{{ session('ok') }}</div> @endif

  <div class="card shadow-sm">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead class="table-light">
          <tr class="text-nowrap">
            <th>#</th>
            <th>العنوان</th>
            <th>الحالة</th>
            <th>التثبيت</th>
            <th>الظهور</th>
            <th>تاريخ النشر</th>
            <th>المؤلف</th>
            <th class="text-center">إجراءات</th>
          </tr>
        </thead>
        <tbody>
          @forelse($items as $row)
            <tr>
              <td>{{ $row->id }}</td>
              <td>
                <div class="fw-semibold">{{ $row->title }}</div>
                @if($row->summary)
                  <small class="text-muted">{{ Str::limit($row->summary, 80) }}</small>
                @endif
              </td>
              <td>
                <span class="badge {{ $row->is_published ? 'bg-success' : 'bg-secondary' }}">
                  {{ $row->is_published ? 'منشور' : 'مسودّة' }}
                </span>
              </td>
              <td>
                <span class="badge {{ $row->is_pinned ? 'bg-primary' : 'bg-light text-dark' }}">
                  {{ $row->is_pinned ? 'مثبّت' : 'غير مثبت' }}
                </span>
              </td>
              <td>
                <span class="badge bg-info text-dark">{{ $row->visibility }}</span>
              </td>
              <td>{{ $row->published_at?->format('Y-m-d H:i') ?? '—' }}</td>
              <td>{{ $row->author?->name ?? '—' }}</td>
              <td class="text-center">
                <div class="btn-group btn-group-sm">
                  <a href="{{ route('admin.news.edit',$row) }}" class="btn btn-outline-primary">تعديل</a>
                  <form action="{{ route('admin.news.toggle-publish',$row) }}" method="post">@csrf @method('PATCH')
                    <button class="btn btn-outline-secondary">{{ $row->is_published ? 'إلغاء النشر' : 'نشر' }}</button>
                  </form>
                  <form action="{{ route('admin.news.toggle-pin',$row) }}" method="post">@csrf @method('PATCH')
                    <button class="btn btn-outline-warning">{{ $row->is_pinned ? 'فك التثبيت' : 'تثبيت' }}</button>
                  </form>
                  <form action="{{ route('admin.news.destroy',$row) }}" method="post" onsubmit="return confirm('تأكيد الحذف؟')">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger">حذف</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="8" class="text-center text-muted py-4">لا توجد أخبار بعد</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="card-footer">{{ $items->links() }}</div>
  </div>
</div>
@endsection
