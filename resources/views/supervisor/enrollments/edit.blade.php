@extends('supervisor.master')
@section('title', 'تعديل تسجيل')

@section('content')
<h2>تعديل التسجيل</h2>
<form method="POST" action="{{ route('supervisor.enrollments.update', $enrollment->id) }}">
    @csrf
    @method('PUT')
    @include('supervisor.enrollments.form')
</form>
@endsection
