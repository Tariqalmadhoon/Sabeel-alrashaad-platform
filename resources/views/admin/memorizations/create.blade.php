@extends('admin.master')

@section('title', 'إضافة تسميع')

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
        box-shadow: 0 4px 15px rgba(46, 204, 113, 0.3);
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
    <div class="container mt-5">

        <h2 class="text-center text-success fw-bold mb-4">إضافة تسميع جديد</h2>

        <div class="card border-success shadow">
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
                <form action="{{ route('admin.memorizations.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="student_id" class="form-label fw-bold">الطالب</label>
                            <select name="student_id" class="form-control">
                                <option value="" disabled selected>اختر الطالب</option>
                                @foreach ($students as $student)
                                    <option value="{{ $student->id }}">{{ $student->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="teacher_id" class="form-label fw-bold">المعلم</label>
                            <select name="teacher_id" class="form-control">
                                <option value="" disabled selected>اختر المعلم</option>
                                @foreach ($teachers as $teacher)
                                    <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="surah" class="form-label fw-bold">السورة</label>
                        <input type="text" name="surah" class="form-control" value="{{ old('surah') }}">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="from_verse" class="form-label fw-bold">من آية</label>
                            <input type="number" name="from_verse" class="form-control" value="{{ old('from_verse') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="to_verse" class="form-label fw-bold">إلى آية</label>
                            <input type="number" name="to_verse" class="form-control" value="{{ old('to_verse') }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label fw-bold">الحالة</label>
                            <select name="status" class="form-control">
                                <option value="" disabled selected>اختر الحالة</option>
                                <option value="new">جديد </option>
                                <option value="memorized">حفظ</option>
                                <option value="review">مراجعة</option>

                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="evaluation" class="form-label fw-bold">التقييم</label>
                            <select class="form-control" name="evaluation">
                                <option value="" disabled selected>اختر التقييم</option>
                                <option value="good">جيد</option>
                                <option value="verygood">جيد جدا </option>
                                <option value="excellent">ممتاز</option>
                                <option value="weak">ضعيف</option>


                            </select>
                        </div>

                    </div>
                    <div class="mb-3">
                        <label for="notes" class="form-label fw-bold">ملاحظات</label>
                        <textarea name="notes" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="date" class="form-label fw-bold">تاريخ التسميع</label>
                        <input type="date" name="date" class="form-control" value="{{ old('date') }}">
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-success px-5">حفظ</button>
                        <a href="{{ route('admin.memorizations.index') }}" class="btn btn-secondary">إلغاء</a>
                    </div>
                </form>
            </div>







        </div>
    </div>
@endsection
@section('scripts')


    <script>
        document.querySelector('input[name="evaluation"]').addEventListener('input', function() {
            document.getElementById('evaluation_display').textContent = 'التقييم: ' + this.value + ' من 10';
        });
    </script>

@endsection
