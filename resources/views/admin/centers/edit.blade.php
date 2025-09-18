@extends('admin.master')

@section('title', 'تعديل مركز')

@section('content')
<style>
   .text-success{
       color: #16A34A !important;
   }
   
    .form-control{
        border: 2px solid  #D1D3E2;
        
    }
   .btn-success {
        background: #16A34A;
        border: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(46, 204, 113, 0.4);
    } .btn-success{
        background-color: #16A34A
    }
    .btn-secondary{
        background-color: #686464;
    }
    .btn-secondary:hover {
        transform: translateY(-2px);
    }
</style>
<div class="container mt-4">
    <h2 class="text-center mb-4 text-success">✏️ تعديل بيانات مركز تحفيظ</h2>

    @if (session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>حدثت أخطاء:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.centers.update', $center->id) }}">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">اسم المركز <span class="text-danger">*</span></label>
                <input type="text" name="name" value="{{ old('name', $center->name) }}" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">الموقع</label>
                <input type="text" name="location" value="{{ old('location', $center->location) }}" class="form-control">
            </div>

            <div class="col-md-12">
                <label class="form-label">الوصف</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description', $center->description) }}</textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">رقم الهاتف</label>
                <input type="text" name="contact_phone" value="{{ old('contact_phone', $center->contact_phone) }}" class="form-control">
            </div>

            <div class="col-md-6">
                <label class="form-label">البريد الإلكتروني</label>
                <input type="email" name="contact_email" value="{{ old('contact_email', $center->contact_email) }}" class="form-control">
            </div>

            <div class="col-md-6">
                <label class="form-label">وقت الافتتاح</label>
                <input type="time" name="opening_time" value="{{ old('opening_time', $center->opening_time) }}" class="form-control">
            </div>

            <div class="col-md-6">
                <label class="form-label">وقت الإغلاق</label>
                <input type="time" name="closing_time" value="{{ old('closing_time', $center->closing_time) }}" class="form-control">
            </div>
        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-success px-5"> حفظ التعديلات</button>
            <a href="{{ route('admin.centers.index') }}" class="btn btn-secondary ms-2">رجوع</a>
        </div>
    </form>
</div>
@endsection
