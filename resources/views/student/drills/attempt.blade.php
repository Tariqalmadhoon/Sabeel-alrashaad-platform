@extends('student.master')
@section('title','محاولتي')

@section('content')
<div class="container mt-4">
  <h4 class="mb-3">تفاصيل محاولتي — {{ $attempt->drill->title }}</h4>

  <div class="card mb-3">
    <div class="card-body">
      <p><strong>الحالة:</strong> {{ $attempt->status }}</p>
      <p><strong>النتيجة:</strong> {{ $attempt->score_raw }} / {{ $attempt->score_max }}</p>
      <p><strong>المدة:</strong> {{ $attempt->duration_seconds }} ثانية</p>
    </div>
  </div>

  <h5 class="mb-3">الإجابات</h5>
  @foreach($attempt->items as $i=>$item)
    @php $base = $item->drillItem; @endphp
    <div class="card mb-2">
      <div class="card-body">
        <h6>السؤال {{ $i+1 }} — النوع: {{ $base->item_type }}</h6>

        @if($base->item_type==='minimal_pair' || $base->item_type==='rule_quiz')
          <p><strong>النص:</strong> {{ $base->content['prompt'] ?? $base->content['question'] ?? '' }}</p>
          <p><strong>إجابتك:</strong> {{ $item->answer_payload['selected_index'] ?? '—' }}</p>
          <p><strong>الصحيح:</strong> {{ $base->content['answer_index'] ?? '—' }}</p>
        @elseif($base->item_type==='repeat_after')
          <p><strong>الصوت المرجعي:</strong></p>
          @if(!empty($base->content['audio_url']))
            <audio controls src="{{ $base->content['audio_url'] }}"></audio>
          @else
            <span class="text-muted">لا يوجد</span>
          @endif
          <hr>
          <p><strong>تسجيلك:</strong></p>
          @if(!empty($item->answer_payload['audio_path']))
            <audio controls src="{{ $item->answer_payload['audio_path'] }}"></audio>
          @else
            <span class="text-muted">لم ترفع ملفًا</span>
          @endif
        @endif

        <p class="mt-2"><strong>الدرجة:</strong> {{ $item->score }} / {{ $item->score_max }}</p>
        @if($item->teacher_notes)
          <p class="text-success"><strong>ملاحظات المعلم:</strong> {{ $item->teacher_notes }}</p>
        @endif
      </div>
    </div>
  @endforeach

  <div class="mt-3">
    <a href="{{ route('student.drills.index') }}" class="btn btn-secondary">رجوع</a>
  </div>
</div>
@endsection
