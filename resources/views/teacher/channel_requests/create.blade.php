@extends('teacher.master')
@section('title','طلب قناة/دمج طلاب')


<style>
    .card-header {
        background-color: rgb(38 180 90) !important;
    }

    form .btn{
                background-color: rgb(38 180 90) !important;

    }
</style>
@section('content')
<div class="card shadow-sm">
  <div class="card-header  text-white">طلب قناة جديدة أو دمج طلاب</div>
  <div class="card-body">
    @if(session('ok')) <div class="alert alert-success">{{ session('ok') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger">{{ implode(' | ', $errors->all()) }}</div> @endif

    <form method="post" action="{{ route('teacher.channel_requests.store') }}">
      @csrf

      <div class="mb-3">
        <label class="form-label">نوع الطلب</label>
        <select name="type" class="form-select" required id="reqType">
          <option value="create_group_channel">إنشاء قناة لمجموعة</option>
          <option value="merge_into_channel">دمج طلاب في قناة موجودة</option>
        </select>
      </div>

      <div class="mb-3 type-create">
        <label class="form-label">اختر المجموعة</label>
        <select name="group_id" class="form-select">
          @foreach($groups as $g)
            <option value="{{ $g->id }}">{{ $g->name }}</option>
          @endforeach
        </select>
      </div>

      <div class="mb-3 type-merge d-none">
        <label class="form-label">اختر القناة المستهدفة</label>
        <select name="conversation_id" class="form-select">
          @foreach($conversations as $c)
            <option value="{{ $c->id }}">{{ $c->title ?? ('قناة #'.$c->id) }}</option>
          @endforeach
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">الطلاب (اختيار متعدد)</label>
        <select name="student_ids[]" class="form-select" multiple required>
          @foreach($groups as $g)
            <optgroup label="مجموعة: {{ $g->name }}">
              @foreach($g->students as $s)
                <option value="{{ $s->id }}">{{ $s->name }}</option>
              @endforeach
            </optgroup>
          @endforeach
        </select>
        <small class="text-muted">اختر الطلاب المطلوب إضافتهم للقناة.</small>
      </div>

      <div class="mb-3">
        <label class="form-label">ملاحظة (اختياري)</label>
        <textarea name="note" class="form-control" rows="2"></textarea>
      </div>

      <button class="btn btn-success">إرسال الطلب</button>
    </form>
  </div>
</div>

@push('scripts')
<script>
  const typeSelect = document.getElementById('reqType');
  const createBox  = document.querySelector('.type-create');
  const mergeBox   = document.querySelector('.type-merge');
  function toggleBoxes(){
    if(typeSelect.value === 'create_group_channel'){ createBox.classList.remove('d-none'); mergeBox.classList.add('d-none'); }
    else { mergeBox.classList.remove('d-none'); createBox.classList.add('d-none'); }
  }
  typeSelect.addEventListener('change', toggleBoxes); toggleBoxes();
</script>
@endpush
@endsection
