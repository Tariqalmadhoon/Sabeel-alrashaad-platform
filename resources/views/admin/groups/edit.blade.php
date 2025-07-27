@extends('admin.master')

@section('title', 'تعديل مجموعة')

@section('content')
<div class="container">
    <h2>تعديل بيانات المجموعة</h2>
    <form method="POST" action="{{ route('admin.groups.update', $group->id) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>اسم المجموعة</label>
            <input type="text" name="name" value="{{ old('name', $group->name) }}" class="form-control" required>
        </div>

        <div class="form-group">
            <label>المركز</label>
            <select name="center_id" class="form-control" required>
                @foreach($centers as $center)
                    <option value="{{ $center->id }}" {{ $group->center_id == $center->id ? 'selected' : '' }}>
                        {{ $center->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>المعلم</label>
            <select name="teacher_id" class="form-control" required>
                @foreach($teachers as $teacher)
                    <option value="{{ $teacher->id }}" {{ $group->teacher_id == $teacher->id ? 'selected' : '' }}>
                        {{ $teacher->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>المستوى</label>
            <input type="number" name="level" value="{{ old('level', $group->level) }}" class="form-control">
        </div>

        <div class="form-group">
            <label>وقت البداية</label>
            <input type="time" name="start_time" value="{{ old('start_time', $group->start_time) }}" class="form-control">
        </div>

        <div class="form-group">
            <label>وقت النهاية</label>
            <input type="time" name="end_time" value="{{ old('end_time', $group->end_time) }}" class="form-control">
        </div>

        <div class="form-group">
            <label>أيام المجموعة</label><br>
            @php
                $selectedDays = explode(',', $group->days);
            @endphp
            @foreach(['السبت','الأحد','الإثنين','الثلاثاء','الأربعاء','الخميس','الجمعة'] as $day)
                <label class="mr-2">
                    <input type="checkbox" name="days[]" value="{{ $day }}"
                        {{ in_array($day, old('days', $selectedDays)) ? 'checked' : '' }}>
                    {{ $day }}
                </label>
            @endforeach
        </div>

        <button type="submit" class="btn btn-primary">تحديث</button>
    </form>
</div>
@endsection
