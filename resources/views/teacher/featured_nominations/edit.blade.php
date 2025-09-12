@extends('teacher.master')
@section('title', ' تعديل طالب متميز')
@section('content')
    <div class="container">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('teacher.featured-nominations.update',$item->id) }}">
                    @method('PUT')
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">المجموعة</label>
                            <input type="text" class="form-control" disabled value="{{ $item->group->name }}"readonly>
                            <input type="hidden" name="group_id" class="form-control" value="{{ $group->id }}">

                        </div>

                        <div class="col-md-3">
                            <label class="form-label">الشهر</label>
                            <input type="number" name="month" class="form-control" min="1" max="12"
                                value="{{ old('month', now()->month) }}" required>
                            @error('month')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">السنة</label>
                            <input type="number" name="year" class="form-control" value="{{ old('year', now()->year) }}"
                                required>
                            @error('year')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">المركز</label>
                            <input id="center_id" value="{{ $group->center->name }}" type="text" name="center_id"
                                class="form-control" disabled readonly>
                            <input type="hidden" name="center_id" class="form-control" value="{{ $item->center->id }}">
                        </div>

                        <div class="col-md-8">
                            <label class="form-label">الطالب</label>
                            <select id="student_id" name="student_id" class="form-select" required>
                                <option value="">— اختر طالب —</option>
                                @foreach ($students as $s)
                                    <option value="{{ $s->id }}">
                                        {{ $s->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('student_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-12">
                            <button class="btn btn-success">حفظ</button>
                            <a href="{{ route('teacher.featured-nominations.index') }}" class="btn btn-primary">إلغاء</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>


@endsection
