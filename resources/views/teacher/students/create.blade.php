@extends('teacher.master')

@section('title', 'إضافة مستخدم')

@section('content')


<div class="container mt-4">

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <h2>إضافة مستخدم جديد</h2>
    <form method="POST" action="{{ route('teacher.students.store') }}">
        @csrf

        @include('teacher.students.form')

        <button type="submit" class="btn btn-success mt-2" style="background: var(--teacher-green-gradient);">حفظ</button>
    </form>
</div>
@endsection
