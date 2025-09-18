@extends('teacher.master')

@section('title', 'تعديل حضور (المعلّم)')

@section('content')
<div class="container py-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h3 class="mb-0">تعديل سجل حضور</h3>
        <a href="{{ route('teacher.attendances.index') }}" class="btn btn-outline-secondary">رجوع</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <div class="fw-bold mb-1">تحقّق من الأخطاء التالية:</div>
            <ul class="mb-0">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <dl class="row mb-4">
                <dt class="col-sm-3">الطالب</dt>
                <dd class="col-sm-9 mb-2">{{ optional($attendance->student)->name }}</dd>

                <dt class="col-sm-3">المجموعة</dt>
                <dd class="col-sm-9 mb-2">{{ optional($attendance->group)->name }}</dd>

                <dt class="col-sm-3">المركز</dt>
                <dd class="col-sm-9 mb-2">{{ optional(optional($attendance->group)->center)->name }}</dd>
            </dl>

            <form method="POST" action="{{ route('teacher.attendances.update', $attendance) }}">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">التاريخ</label>
                        <input type="date" name="date" class="form-control"
                               value="{{ old('date', \Illuminate\Support\Carbon::parse($attendance->date)->toDateString()) }}" required>
                        @error('date') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">الحالة</label>
                        <select name="status" class="form-select" required>
                            @foreach ($labels as $value => $label)
                                <option value="{{ $value }}" @selected(old('status', $attendance->status) === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('status') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">ملاحظات</label>
                        <input type="text" name="notes" class="form-control"
                               value="{{ old('notes', $attendance->notes) }}" placeholder="اختياري">
                        @error('notes') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
                    <a href="{{ route('teacher.attendances.index') }}" class="btn btn-light">إلغاء</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
