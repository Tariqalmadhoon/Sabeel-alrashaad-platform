@extends('supervisor.master')

@section('title', 'تعديل المجموعة')

@section('content')
<div class="container">
    <h2>تعديل المجموعة: <span class="text-success">{{ $group->name }}</span></h2>

    @if($errors->any())
        <div class="alert alert-danger animate__animated animate__shakeX">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('supervisor.groups.update', $group->id) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>اسم المجموعة</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $group->name) }}" required>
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
            <input type="number" name="level" class="form-control" value="{{ old('level', $group->level) }}">
        </div>

        <div class="form-group">
            <label>وقت البداية</label>
            <input type="time" name="start_time" class="form-control" value="{{ old('start_time', $group->start_time) }}">
        </div>

        <div class="form-group">
            <label>وقت النهاية</label>
            <input type="time" name="end_time" class="form-control" value="{{ old('end_time', $group->end_time) }}">
        </div>

        <div class="form-group">
            <label>أيام المجموعة</label><br>
            @php
                $selectedDays = explode(',', $group->days ?? '');
            @endphp
            @foreach(['السبت','الأحد','الإثنين','الثلاثاء','الأربعاء','الخميس','الجمعة'] as $day)
                <label class="mr-2">
                    <input type="checkbox" name="days[]" value="{{ $day }}" {{ in_array($day, $selectedDays) ? 'checked' : '' }}>
                    {{ $day }}
                </label>
            @endforeach
        </div>

        <button type="submit" class="btn btn-primary">تحديث</button>
    </form>
</div>
@endsection
