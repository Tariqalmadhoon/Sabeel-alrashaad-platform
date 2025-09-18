@extends('admin.master')

@section('title', 'إضافة مراجعة')

@section('content')
<style>
  .text-center{
    color: #16A34A;
  } 
  .form-control{
        border: 2px solid #D1D3E2;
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
<div class="container mt-5" >
    <h2 class="text-center fw-bold mb-4">إضافة مراجعة جديدة</h2>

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
                    <button type="submit" class="btn btn-success px-5"">حفظ</button>
                    <a href="{{ route('admin.revisions.index') }}" class="btn btn-secondary">إلغاء</a>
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
