@extends('supervisor.master')

@section('title', 'إضافة مستخدم')

@section('content')
<div class="container mt-4">
    <h2>إضافة مستخدم جديد</h2>
    <form method="POST" action="{{ route('supervisor.users.store') }}">
        @csrf

        @include('supervisor.users.form')

        <button type="submit" class="btn btn-success">حفظ</button>
    </form>
</div>
@endsection
