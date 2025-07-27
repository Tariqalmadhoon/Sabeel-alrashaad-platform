@extends('teacher.master')

@section('title', 'إضافة مستخدم')

@section('content')


<div class="container mt-4">
    <h2>إضافة مستخدم جديد</h2>
    <form method="POST" action="{{ route('teacher.students.store') }}">
        @csrf

        @include('teacher.students.form')

        <button type="submit" class="btn btn-success mt-2">حفظ</button>
    </form>
</div>
@endsection
