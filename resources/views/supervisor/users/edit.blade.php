@extends('supervisor.master')

@section('title', 'تعديل مستخدم')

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

<div class="container mt-4">
    <h2>تعديل بيانات المستخدم</h2>
    <form method="POST" action="{{ route('supervisor.users.update', $user->id) }}">
        @csrf
        @method('PUT')

        @include('supervisor.users.form', ['edit' => true])

        <button type="submit" class="btn btn-primary">تحديث</button>
    </form>
</div>
@endsection
