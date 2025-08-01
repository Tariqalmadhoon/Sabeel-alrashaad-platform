@extends('admin.master')

@section('title', 'إضافة مركز')

@section('content')
<<<<<<< HEAD

    <div class="container">
        @if($errors->any())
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
                <select name="supervisor_id" class="form-control" required>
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
=======
    <div class="container">
        <h2>إضافة مركز تحفيظ</h2>
        <form method="POST" action="{{ route('admin.centers.store') }}">
            @csrf

            <div class="form-group">
                <label>اسم المركز</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="أدخل اسم المركز">
                @error('name')
                    <div style="color: red">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>اسم المشرف</label>
                <select name="supervisor" id="supervisor" class="form-control @error('supervisor') is-invalid @enderror">
                    <option selected disabled>اختر المشرف</option>
                    @foreach ($supervisors as $supervisor)
                        <option value="{{ $supervisor->id }}" {{ old('supervisor') == $supervisor->id ? 'selected' : '' }}>
                            {{ $supervisor->name }}
                        </option>
                    @endforeach
                </select>
                @error('supervisor')
                    <div style="color: red">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>الموقع</label>
                <input type="text" name="location" class="form-control @error('location') is-invalid @enderror" value="{{ old('location') }}" >
                @error('location')
                    <div style="color: red">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>الوصف</label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                @error('description')
                    <div style="color: red">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>الهاتف</label>
                <input type="text" name="contact_phone" class="form-control @error('contact_phone') is-invalid @enderror" value="{{ old('contact_phone') }}">
                @error('contact_phone')
                    <div style="color: red">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>البريد الإلكتروني</label>
                <input type="email" name="contact_email" class="form-control @error('contact_email') is-invalid @enderror" value="{{ old('contact_email') }}">
                @error('contact_email')
                    <div style="color: red">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>وقت الافتتاح</label>
                <input type="time" name="opening_time" class="form-control @error('opening_time') is-invalid @enderror" value="{{ old('opening_time') }}">
                @error('opening_time')
                    <div style="color: red">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>وقت الإغلاق</label>
                <input type="time" name="closing_time" class="form-control @error('closing_time') is-invalid @enderror" value="{{ old('closing_time') }}">
                @error('closing_time')
                    <div style="color: red">{{ $message }}</div>
                @enderror
>>>>>>> 814834d1f4d878db205d15320bda6b622a6aab95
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
