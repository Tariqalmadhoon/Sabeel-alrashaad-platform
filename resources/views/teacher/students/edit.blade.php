@extends('teacher.master')
@section('title', 'تعديل طالب')

@section('content')
<div class="container mt-4">

  @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <h2>تعديل بيانات الطالب</h2>

  <form method="POST" action="{{ route('teacher.students.update', $student->id) }}" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      @include('teacher.students.form', ['student' => $student])

      <button type="submit" class="btn btn-primary mt-2">تحديث</button>
      <a href="{{ route('teacher.students.index') }}" class="btn btn-secondary mt-2">رجوع</a>
  </form>
</div>
@endsection
