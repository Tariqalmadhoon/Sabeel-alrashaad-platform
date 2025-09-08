 @extends('student.master')
@section('title', $drill->title)

@section('content')
<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4>{{ $drill->title }} <small class="text-muted">({{ $drill->duration_seconds }} ثانية)</small></h4>
    <div id="timer" class="badge bg-success fs-6 px-3"></div>
  </div>

  <form id="attemptForm" method="POST" action="{{ route('student.drills.submit',$drill) }}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="started_at" id="started_at" value="{{ now() }}">

    @foreach($items as $idx => $item)
      <div class="card mb-3 drill-item" data-index="{{ $idx }}" @if($idx>0) style="display:none" @endif>
        <div class="card-body">
          <h6 class="mb-2">السؤال {{ $idx+1 }} / {{ $items->count() }}</h6>

          @if($item->item_type === 'minimal_pair')
            <p>{{ $item->content['prompt'] ?? 'اختر الإجابة الصحيحة' }}</p>
            @foreach($item->content['options'] ?? [] as $i=>$opt)
              <div class="form-check">
                <input class="form-check-input" type="radio" name="answers[{{ $item->id }}][selected_index]" value="{{ $i }}" id="o{{ $item->id }}-{{ $i }}">
                <label class="form-check-label" for="o{{ $item->id }}-{{ $i }}">{{ $opt }}</label>
              </div>
            @endforeach

          @elseif($item->item_type === 'rule_quiz')
            <p>{{ $item->content['question'] ?? 'سؤال' }}</p>
            @foreach($item->content['choices'] ?? [] as $i=>$opt)
              <div class="form-check">
                <input class="form-check-input" type="radio" name="answers[{{ $item->id }}][selected_index]" value="{{ $i }}" id="c{{ $item->id }}-{{ $i }}">
                <label class="form-check-label" for="c{{ $item->id }}-{{ $i }}">{{ $opt }}</label>
              </div>
            @endforeach
            @if(!empty($item->content['explain']))
              <p class="text-muted mt-2">تلميح: {{ $item->content['explain'] }}</p>
            @endif

          @elseif($item->item_type === 'repeat_after')
            <p class="mb-2">استمع ثم سجّل تقليدك:</p>
            @if(!empty($item->content['audio_url']))
              <audio controls src="{{ $item->content['audio_url'] }}"></audio>
            @endif
            <input type="file" class="form-control mt-2" name="answers[{{ $item->id }}][audio_file]" accept="audio/*">
            <small class="text-muted">الحد الأقصى {{ $item->content['max_seconds'] ?? 15 }} ثانية. {{ $item->content['hint'] ?? '' }}</small>
          @endif
        </div>
      </div>
    @endforeach

 <div class="d-flex justify-content-between">
  <button type="button" class="btn btn-outline-secondary" id="prevBtn" disabled>السابق</button>
  <button type="button" class="btn btn-primary" id="nextBtn">التالي</button>
  <button type="submit" class="btn btn-success" id="submitBtn">إنهاء وإرسال</button>
</div>

  </form>
</div>

<script>
  let idx=0, total={{ $items->count() }}, duration={{ $drill->duration_seconds }};
  const items=document.querySelectorAll('.drill-item');
  const prevBtn=document.getElementById('prevBtn');
  const nextBtn=document.getElementById('nextBtn');
  const submitBtn=document.getElementById('submitBtn');
  const timerEl=document.getElementById('timer');

 function show(i){
  items[idx].style.display='none';
  idx=i; items[idx].style.display='block';
  prevBtn.disabled = (idx===0);
  // زر التالي يختفي عند آخر سؤال
  if(idx===total-1){ nextBtn.classList.add('d-none'); }
  else { nextBtn.classList.remove('d-none'); }
}

  prevBtn.onclick=()=>show(idx-1);
  nextBtn.onclick=()=>show(idx+1);

  // تايمر تلقائي
  let t=duration;
  const tick=setInterval(()=>{
    const m=Math.floor(t/60), s=t%60;
    timerEl.textContent=`${m}:${s.toString().padStart(2,'0')}`;
    if(--t<0){ clearInterval(tick); document.getElementById('attemptForm').submit(); }
  },1000);


</script>
@endsection
