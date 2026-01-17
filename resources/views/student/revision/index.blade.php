@extends('student.master')
@section('title','ديوان الحفاظ')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center py-5">
                    <div class="mb-3">
                        <i class="fa-solid fa-lock fa-3x text-success"></i>
                    </div>
                    <h4 class="fw-bold text-dark mb-3">🚫 هذا القسم غير متاح لك</h4>
                    <p class="text-muted mb-4" style="line-height: 1.8;">
                        قسم <strong>ديوان الحفاظ</strong> مخصص فقط للطلاب الذين أتمّوا حفظ القرآن الكريم كاملاً.<br>
                        عند إتمامك الحفظ الكامل سيتم تفعيل هذا القسم تلقائيًا بإذن الله.
                    </p>
                    <a href="{{ route('student.dashboard') }}" class="btn btn-success">
                        <i class="fa-solid fa-arrow-left"></i> العودة للوحة التحكم
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
