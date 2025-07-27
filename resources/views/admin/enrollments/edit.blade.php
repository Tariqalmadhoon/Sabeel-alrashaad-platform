@extends('admin.master')
@section('title', 'تعديل تسجيل')

@section('content')
<h2>تعديل التسجيل</h2>
<form method="POST" action="{{ route('admin.enrollments.update', $enrollment->id) }}">
    @csrf
    @method('PUT')
    @include('admin.enrollments.form')
</form>
@endsection
