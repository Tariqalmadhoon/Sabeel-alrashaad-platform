@extends('admin.master')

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
    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf

        @include('admin.users.form')

        <button type="submit" class="btn btn-success" style="background-color:#16A34A;">حفظ</button>
    </form>
</div>
@endsection
