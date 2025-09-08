 @extends('teacher.master')
@section('title','إنشاء تمرين')

@section('content')
<div class="container mt-4">
  <h4 class="mb-3">إنشاء تمرين قصير</h4>
  <form method="POST" action="{{ route('teacher.drills.store') }}" enctype="multipart/form-data" id="drillForm">
    @csrf
    <div class="row g-3 mb-3">
      <div class="col-md-6">
        <label class="form-label">عنوان التمرين</label>
        <input name="title" class="form-control" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">النوع العام</label>
        <select name="type" class="form-select">
          <option value="minimal_pair">minimal_pair</option>
          <option value="rule_quiz">rule_quiz</option>
          <option value="repeat_after">repeat_after</option>
          <option value="mixed">mixed</option>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">المدة (ث)</label>
        <input name="duration_seconds" type="number" class="form-control" min="30" max="900" value="120">
      </div>
      <div class="col-md-6">
        <label class="form-label">وسم المهارة (اختياري)</label>
        <input name="skill_tag" class="form-control" placeholder="tajweed_tarqiq">
      </div>
    </div>

    <hr>
    <div class="d-flex justify-content-between align-items-center mb-2">
      <h5>العناصر</h5>
      <div>
        <button type="button" class="btn btn-outline-primary btn-sm" onclick="addItem('minimal_pair')">+ minimal_pair</button>
        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="addItem('rule_quiz')">+ rule_quiz</button>
        <button type="button" class="btn btn-outline-success btn-sm" onclick="addItem('repeat_after')">+ repeat_after</button>
      </div>
    </div>

    <div id="itemsWrap"></div>

    <div class="mt-3">
      <button class="btn btn-success">حفظ التمرين</button>
    </div>
  </form>
</div>

<script>
let idx=0;
function addItem(type){
  const wrap=document.getElementById('itemsWrap');
  const card=document.createElement('div');
  card.className='card mb-3';
  card.innerHTML = renderItem(type, idx);
  wrap.appendChild(card);
  idx++;
}
function renderItem(type, i){
  if(type==='minimal_pair'){
    return `
    <div class="card-body">
      <div class="d-flex justify-content-between">
        <h6>minimal_pair #${i+1}</h6>
        <button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.card').remove()">حذف</button>
      </div>
      <input type="hidden" name="items[${i}][item_type]" value="minimal_pair">
      <div class="mb-2">
        <label class="form-label">النص/التوجيه</label>
        <input name="items[${i}][prompt]" class="form-control" placeholder="اختر الإجابة الصحيحة">
      </div>
      <div class="row g-2">
        <div class="col-md-6"><input name="items[${i}][options][]" class="form-control" placeholder="خيار 1"></div>
        <div class="col-md-6"><input name="items[${i}][options][]" class="form-control" placeholder="خيار 2"></div>
      </div>
      <div class="mt-2">
        <label class="form-label">رقم الإجابة الصحيحة (يبدأ من 0)</label>
        <input type="number" name="items[${i}][answer_index]" class="form-control" value="0" min="0" max="3">
      </div>
    </div>`;
  }
  if(type==='rule_quiz'){
    return `
    <div class="card-body">
      <div class="d-flex justify-content-between">
        <h6>rule_quiz #${i+1}</h6>
        <button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.card').remove()">حذف</button>
      </div>
      <input type="hidden" name="items[${i}][item_type]" value="rule_quiz">
      <div class="mb-2">
        <label class="form-label">السؤال</label>
        <input name="items[${i}][question]" class="form-control" placeholder="حكم النون الساكنة قبل الباء؟">
      </div>
      <div class="row g-2">
        <div class="col-md-6"><input name="items[${i}][choices][]" class="form-control" placeholder="خيار 1"></div>
        <div class="col-md-6"><input name="items[${i}][choices][]" class="form-control" placeholder="خيار 2"></div>
        <div class="col-md-6 mt-2"><input name="items[${i}][choices][]" class="form-control" placeholder="خيار 3"></div>
        <div class="col-md-6 mt-2"><input name="items[${i}][choices][]" class="form-control" placeholder="خيار 4 (اختياري)"></div>
      </div>
      <div class="mt-2">
        <label class="form-label">رقم الإجابة الصحيحة (يبدأ من 0)</label>
        <input type="number" name="items[${i}][answer_index]" class="form-control" value="0" min="0" max="3">
      </div>
      <div class="mt-2">
        <label class="form-label">شرح (اختياري)</label>
        <input name="items[${i}][explain]" class="form-control">
      </div>
    </div>`;
  }
  // repeat_after
  return `
  <div class="card-body">
    <div class="d-flex justify-content-between">
      <h6>repeat_after #${i+1}</h6>
      <button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.card').remove()">حذف</button>
    </div>
    <input type="hidden" name="items[${i}][item_type]" value="repeat_after">
    <div class="mb-2">
      <label class="form-label">ملف صوت المرجع (اختياري)</label>
      <input type="file" name="items[${i}][audio_file]" class="form-control" accept="audio/*">
    </div>
    <div class="mb-2">
      <label class="form-label">أو رابط صوت (بدلاً من الرفع)</label>
      <input name="items[${i}][audio_url]" class="form-control" placeholder="/storage/drills/.. أو https://...">
    </div>
    <div class="row g-2">
      <div class="col-md-4">
        <label class="form-label">الحد الأقصى (ث)</label>
        <input type="number" name="items[${i}][max_seconds]" class="form-control" value="15" min="5" max="60">
      </div>
      <div class="col-md-8">
        <label class="form-label">تلميح للطالب</label>
        <input name="items[${i}][hint]" class="form-control" placeholder="ركز على مخرج الراء مثلاً">
      </div>
    </div>
  </div>`;
}
</script>
@endsection
