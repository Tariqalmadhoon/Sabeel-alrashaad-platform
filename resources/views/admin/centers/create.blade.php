@extends('admin.master')

@section('title', 'إضافة مركز')

@section('content')

    <div class="container">
        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <h2>إضافة مركز تحفيظ</h2>
        <form method="POST" action="{{ route('admin.centers.store') }}">
            @csrf

            <div class="form-group">
                <label>اسم المركز</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="form-group">
                <label>المشرف المسؤول عن المركز</label>
                <select name="supervisor_id" class="form-control">
                    <option value="">اختر مشرفاً</option>
                    @foreach ($supervisors as $supervisor)
                        <option value="{{ $supervisor->id }}">{{ $supervisor->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>الموقع</label>
                <input type="text" name="location" class="form-control">
            </div>

            <div class="form-group">
                <label>الوصف</label>
                <textarea name="description" class="form-control"></textarea>
            </div>

            <div class="form-group">
                <label>الهاتف</label>
                <input type="text" name="contact_phone" class="form-control">
            </div>

            <div class="form-group">
                <label>البريد الإلكتروني</label>
                <input type="email" name="contact_email" class="form-control">
            </div>

            <div class="form-group">
                <label>وقت الافتتاح</label>
                <input type="time" name="opening_time" class="form-control">
            </div>

            <div class="form-group">
                <label>وقت الإغلاق</label>
                <input type="time" name="closing_time" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">حفظ</button>
        </form>
    </div>
@endsection

{{-- @push('styles')
    <style>
        .is-invalid {
            border-color: red;
        }
    </style>
@endpush --}}
