@extends('admin.master')

@section('title', 'إضافة مجموعة')

@section('content')


       @if($errors->any())
    <div class="alert alert-danger animate__animated animate__shakeX">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="container">
    <h2>إضافة مجموعة جديدة</h2>
    <form method="POST" action="{{ route('admin.groups.store') }}">
        @csrf

        <div class="form-group">
            <label>اسم المجموعة</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="form-group">
            <label>المركز</label>
            <select name="center_id" class="form-control" required>
                @foreach($centers as $center)
                    <option value="{{ $center->id }}">{{ $center->name }}</option>
                @endforeach
            </select>
        </div>

<div class="form-group">
    <label>المعلم</label>
    <select name="teacher_id" class="form-control" required>
        @if($teachers->isEmpty())
            <option disabled>لا يوجد معلم متاح حالياً، كل المعلمين مرتبطين بمجموعة أخرى</option>
        @else
            @foreach($teachers as $teacher)
                <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
            @endforeach
        @endif
    </select>
</div>

        <div class="form-group">
            <label>المستوى</label>
            <input type="number" name="level" class="form-control">
        </div>

        <div class="form-group">
            <label>وقت البداية</label>
            <input type="time" name="start_time" class="form-control">
        </div>

        <div class="form-group">
            <label>وقت النهاية</label>
            <input type="time" name="end_time" class="form-control">
        </div>

        <div class="form-group">
            <label>أيام المجموعة</label><br>
            @foreach(['السبت','الأحد','الإثنين','الثلاثاء','الأربعاء','الخميس','الجمعة'] as $day)
                <label class="mr-2">
                    <input type="checkbox" name="days[]" value="{{ $day }}"> {{ $day }}
                </label>
            @endforeach
        </div>

        <button type="submit" class="btn btn-primary">حفظ</button>
    </form>
</div>
@endsection
