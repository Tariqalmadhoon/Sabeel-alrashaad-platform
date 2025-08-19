@extends('teacher.master')

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <h4 class="mb-3">تعديل الحصة </h4>

    <form method="POST" action="{{ route('teacher.remote-sessions.update',$session->id) }}">
        @csrf
        @method('PUT')
        <div class="row g-3">


            <div class="col-md-8">
                <label class="form-label">عنوان الحصة *</label>
                <input type="text" name="title" class="form-control" value="{{ $session->title }}" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">مدة الحصة (دقيقة) *</label>
                <input type="number" name="duration" class="form-control" value="60" min="15" value="{{ $session->duration }}" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">تاريخ ووقت الحصة *</label>
                <input type="datetime-local" name="start_time" class="form-control" value="{{ $session->start_time->format('Y-m-d\TH:i') }}" required>
            </div>
        </div>

        <button class="btn btn-success mt-3">تأكيد</button>
    </form>
@endsection
