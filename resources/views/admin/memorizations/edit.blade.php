@extends('admin.master')

@section('title', 'تعديل التسميع ')
@section('styles')
<style>
    select[name="status"] {
        padding-left: 30px;
    }
</style>
@endsection
@section('content')
    <div class="container mt-5">

        <h2 class="text-center fw-bold mb-4" style="color: #16A34A;"">تعديل التسميع </h2>

        <div class="card shadow " style="border-radius: 30px">
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
                <form action="{{ route('admin.memorizations.update', $memorization->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="student_id" class="form-label fw-bold">الطالب</label>
                            <input type="text" class="form-control" value="{{ $memorization->student->name }}" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="teacher_id" class="form-label fw-bold">المعلم</label>
                            <input type="text" class="form-control" value="{{ $memorization->teacher->name }}" readonly>

                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="surah" class="form-label fw-bold">السورة</label>
                        <input type="text" name="surah" class="form-control" value="{{ $memorization->surah }}">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="from_verse" class="form-label fw-bold">من آية</label>
                            <input type="number" name="from_verse" class="form-control"
                                value="{{ $memorization->from_verse }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="to_verse" class="form-label fw-bold">إلى آية</label>
                            <input type="number" name="to_verse" class="form-control"
                                value="{{ $memorization->to_verse }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label fw-bold">الحالة</label>
                            <select name="status" class="form-control">
                                @if ($memorization->status === 'new')
                                    <option value="{{ $memorization->status }}" disabled selected>جديد</option>
                                @elseif($memorization->status === 'memorized')
                                    <option value="{{ $memorization->status }}" disabled selected>حفظ</option>
                                @else
                                    <option value="{{ $memorization->status }}" disabled selected>
                                        مراجعة</option>
                                @endif
                                <option value="new">جديد </option>
                                <option value="memorized">حفظ</option>
                                <option value="review">مراجعة</option>

                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="evaluation" class="form-label fw-bold">التقييم</label>
                            <select class="form-control" name="evaluation">
                                @if ($memorization->evaluation === 'good')
                                    <option value="good" disabled selected>جيد</option>
                                @elseif($memorization->evaluation === 'verygood')
                                    <option value="verygood" disabled selected>جيد جدا </option>
                                @elseif($memorization->evaluation === 'excellent')
                                    <option value="excellent" disabled selected>ممتاز</option>
                                @else
                                    <option value="weak" disabled selected>ضعيف</option>
                                @endif
                                <option value="good">جيد</option>
                                <option value="verygood">جيد جدا </option>
                                <option value="excellent">ممتاز</option>
                                <option value="weak">ضعيف</option>



                            </select>
                        </div>

                    </div>
                    <div class="mb-3">
                        <label for="notes" class="form-label fw-bold">ملاحظات</label>
                        <textarea name="notes" class="form-control" rows="3">{{ $memorization->notes }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="date" class="form-label fw-bold">تاريخ التسميع</label>
                        <input type="date" name="date" class="form-control" value="{{ $memorization->date }}">
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-success px-4 ml-3"style="background-color: #16A34A;"">تحديث</button>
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
