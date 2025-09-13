@extends('admin.master')

@section('title', 'إضافة مراجعة')

@section('content')
<div class="container mt-5" >
    <h2 class="text-center fw-bold mb-4" style="color:#16A34A;">إضافة مراجعة جديدة</h2>

    <div class="card border-success shadow">
        <div class="card-body">
            <form action="{{ route('admin.revisions.store') }}" method="POST">
                @csrf

               
                <div class="form-group mb-3 d-flex align-items-center">
                <label for="student_id" class="ml-3">الطالب</label>
                <select name="student_id" class="form-control w-25" required>
                <option value="">اختر الطالب</option>
                @foreach($students as $student)
                <option value="{{ $student->id }}">{{ $student->name }}</option>
                @endforeach
               </select>
            </div>

              <div class="form-group mb-3 d-flex align-items-center">
             <label for="teacher_id" class="ml-3">المعلم</label>
             <select name="teacher_id" class="form-control w-25" required>
             <option value="">اختر المعلم</option>
             @foreach($teachers as $teacher)
             <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
             @endforeach
            </select>
            </div>
              

                <div class="mb-3">
                    <label for="surah" class="form-label fw-bold">السورة</label>
                    <input type="text" name="surah" class="form-control" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="from_verse" class="form-label fw-bold">من آية</label>
                        <input type="number" name="from_verse" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="to_verse" class="form-label fw-bold">إلى آية</label>
                        <input type="number" name="to_verse" class="form-control" required>
                    </div>
                </div>

                
                <div class="form-group mb-3 d-flex align-items-center">
               <label for="status" class="form-label fw-bold ml-3">الحالة</label>
               <select name="status" class="form-control w-25" required>
                        <option value="new">جديد </option>
                        <option value="memorized">حفظ</option>
                        <option value="review">مراجعة</option>
                        </select>
               </div>
                <div class="mb-3">
                    <label for="evaluation" class="form-label fw-bold">التقييم</label>
                    <input type="text" name="evaluation" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="notes" class="form-label fw-bold">ملاحظات</label>
                    <textarea name="notes" class="form-control" rows="3"></textarea>
                </div>

                <div class="mb-3">
                    <label for="date" class="form-label fw-bold">تاريخ التسميع</label>
                    <input type="date" name="date" class="form-control" required>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-success px-5" style="background-color:#16A34A;">حفظ</button>
                    <a href="{{ route('admin.revisions.index') }}" class="btn btn-secondary" style="background-color:#686464;">إلغاء</a>
                </div>
            </form>
                    @if ($errors->any())
                    <div>
                    @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                    @endforeach
                    </div>
                    @endif
        </div>
    </div>
</div>
@endsection
