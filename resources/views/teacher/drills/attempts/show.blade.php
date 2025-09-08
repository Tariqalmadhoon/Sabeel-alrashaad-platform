 @extends('teacher.master')
@section('title','تقييم محاولة')

@section('content')
<div class="container mt-4">
  @if(session('ok')) <div class="alert alert-success">{{ session('ok') }}</div> @endif

  <h4 class="mb-2">محاولة: {{ $attempt->student->name ?? 'طالب' }} — {{ $attempt->drill->title }}</h4>
  <p class="text-muted">النتيجة الحالية: {{ $attempt->score_raw }} / {{ $attempt->score_max }} — الحالة: {{ $attempt->status }}</p>

  <form method="POST" action="{{ route('teacher.drills.attempts.grade',$attempt) }}">
    @csrf
    <div class="accordion" id="acc">
      @foreach($attempt->items as $i=>$it)
        @php $base = $it->drillItem; @endphp
        <div class="accordion-item">
          <h2 class="accordion-header" id="h{{ $i }}">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#c{{ $i }}">
              بند {{ $i+1 }} — نوع: {{ $base->item_type }} — ({{ $it->score }} / {{ $it->score_max }})
              @if($it->review_status==='pending_review') <span class="badge bg-warning ms-2">بانتظار التقييم</span> @endif
            </button>
          </h2>
          <div id="c{{ $i }}" class="accordion-collapse collapse" data-bs-parent="#acc">
            <div class="accordion-body">
              @if($base->item_type==='minimal_pair')
                <p><strong>النص:</strong> {{ $base->content['prompt'] ?? '' }}</p>
                <p><strong>إجابة الطالب:</strong> {{ $it->answer_payload['selected_index'] ?? '—' }}</p>
                <p><strong>الصحيح:</strong> {{ $base->content['answer_index'] ?? '—' }}</p>
              @elseif($base->item_type==='rule_quiz')
                <p><strong>السؤال:</strong> {{ $base->content['question'] ?? '' }}</p>
                <p><strong>إجابة الطالب:</strong> {{ $it->answer_payload['selected_index'] ?? '—' }}</p>
                <p><strong>الصحيح:</strong> {{ $base->content['answer_index'] ?? '—' }}</p>
                @if(!empty($base->content['explain'])) <p class="text-muted">شرح: {{ $base->content['explain'] }}</p> @endif
              @else
                <p><strong>مرجع المعلم:</strong></p>
                @if(!empty($base->content['audio_url'])) <audio controls src="{{ $base->content['audio_url'] }}"></audio> @else <span class="text-muted">لا يوجد</span> @endif
                <hr>
                <p><strong>تسجيل الطالب:</strong></p>
                @if(!empty($it->answer_payload['audio_path'])) <audio controls src="{{ $it->answer_payload['audio_path'] }}"></audio> @else <span class="text-muted">لم يرفع ملفًا</span> @endif
              @endif

              <div class="row g-2 mt-2">
                <div class="col-md-2">
                  <label class="form-label">الدرجة</label>
                  <input type="number" class="form-control" name="items[{{ $it->id }}][score]" min="0" max="{{ $it->score_max }}" value="{{ $it->score }}">
                </div>
                <div class="col-md-10">
                  <label class="form-label">ملاحظات المعلم</label>
                  <input class="form-control" name="items[{{ $it->id }}][teacher_notes]" value="{{ $it->teacher_notes }}">
                </div>
              </div>

            </div>
          </div>
        </div>
      @endforeach
    </div>

    <div class="mt-3">
      <button class="btn btn-primary">حفظ التقييم</button>
    </div>
  </form>
</div>
@endsection
