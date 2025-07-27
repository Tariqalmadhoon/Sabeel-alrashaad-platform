@extends('admin.master')

@section('title', 'تعديل مستخدم')

@section('content')
<div class="container mt-4">
    <h2>تعديل بيانات المستخدم</h2>
    <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
        @csrf
        @method('PUT')

        @include('admin.users.form', ['edit' => true])

        <button type="submit" class="btn btn-primary">تحديث</button>
    </form>
</div>
@endsection
