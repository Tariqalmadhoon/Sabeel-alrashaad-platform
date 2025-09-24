@extends('admin.master')

@section('title','إنشاء قناة')

@section('content')
<div class="card">
  <div class="card-header">إنشاء قناة جديدة</div>
  <div class="card-body">
    <form action="{{ route('admin.channel.store') }}" method="POST">
      @csrf

      {{-- العنوان --}}
      <div class="mb-3">
        <label class="form-label">العنوان (اختياري)</label>
        <input type="text" name="title" value="{{ old('title') }}" class="form-control @error('title') is-invalid @enderror">
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      {{-- النوع --}}
      <div class="mb-3">
        <label class="form-label">نوع القناة</label>
        <select name="type" id="type" class="form-control @error('type') is-invalid @enderror">
          @foreach($types as $t)
            <option value="{{ $t }}" @selected(old('type')===$t)>{{ $t }}</option>
          @endforeach
        </select>
        @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      {{-- المجموعة (يظهر عند type=group) --}}
      <div class="mb-3 d-none" id="groupWrap">
        <label class="form-label">المجموعة</label>
        <select name="group_id" class="form-control @error('group_id') is-invalid @enderror">
          <option value="">-- اختر مجموعة --</option>
          @foreach($groups as $g)
            <option value="{{ $g->id }}" @selected(old('group_id')==$g->id)>{{ $g->name }}</option>
          @endforeach
        </select>
        @error('group_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      {{-- المركز (يظهر عند type=center) --}}
      <div class="mb-3 d-none" id="centerWrap">
        <label class="form-label">المركز</label>
        <select name="center_id" class="form-control @error('center_id') is-invalid @enderror">
          <option value="">-- اختر مركز --</option>
          @foreach($centers as $c)
            <option value="{{ $c->id }}" @selected(old('center_id')==$c->id)>{{ $c->name }}</option>
          @endforeach
        </select>
        @error('center_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      {{-- المشاركون --}}
     {{-- المشاركون --}}
<div class="mb-3">
  <label class="form-label">
    المشاركون
    <small class="text-muted d-block">
      Direct: اختر مستخدمين فقط — Group/Center: أي عدد
    </small>
  </label>





  {{-- بحث فوري داخل قائمة المستخدمين --}}
  <div class="input-group mb-2">
    <span class="input-group-text"><i class="fas fa-search"></i></span>
    <input type="text" id="participantSearch" class="form-control" placeholder="ابحث بالاسم / المركز / المجموعة / ID">
  </div>

  {{-- قائمة المشاركين المتعددة --}}
  <select name="participants[]" id="participants" multiple size="12"
          class="form-control @error('participants') is-invalid @enderror"
          style="font-family: inherit;">
    @foreach($users as $u)
      <option
        value="{{ $u->id }}"
        data-center-id="{{ $u->center_id ?? '' }}"
        data-group-id="{{ $u->group_id ?? '' }}"
        data-center-name="{{ $u->center?->name ?? '' }}"
        data-group-name="{{ $u->group?->name ?? '' }}"
        @if(collect(old('participants',[]))->contains($u->id)) selected @endif
      >
        {{-- سطر واضح ومختصر --}}
        {{ $u->name }} — ID:{{ $u->id }}
        @if($u->center) — [Center: {{ $u->center->name }}] @endif
        @if($u->group)  — [Group: {{ $u->group->name }}]  @endif
      </option>
    @endforeach
  </select>

  @error('participants') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
  @error('participants.*') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror

  {{-- أزرار مساعدة --}}
  <div class="d-flex flex-wrap gap-2 mt-2">
    <button type="button" id="btnClearSelection" class="btn btn-sm btn-outline-secondary">مسح الاختيار</button>
    <button type="button" id="btnSelectVisible" class="btn btn-sm btn-outline-dark">تحديد العناصر الظاهرة</button>
  </div>
</div>


      <button class="btn btn-primary">حفظ</button>
      <a href="{{ route('admin.channel.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
  </div>
</div>

{{-- سكربت إظهار/إخفاء الحقول حسب النوع + تنبيه direct --}}
@section('js')






<script>




  (function(){
    const participants   = document.getElementById('participants');
    const centerPicker   = document.getElementById('centerPicker');
    const groupPicker    = document.getElementById('groupPicker');
    const btnAddCenter   = document.getElementById('btnAddCenter');
    const btnAddGroup    = document.getElementById('btnAddGroup');
    const btnClear       = document.getElementById('btnClearSelection');
    const btnSelectVis   = document.getElementById('btnSelectVisible');
    const searchInput    = document.getElementById('participantSearch');


    // مسح كل الاختيارات
    btnClear.addEventListener('click', () => {
      [...participants.options].forEach(o => o.selected = false);
    });

    // تحديد كل العناصر الظاهرة بعد الفلترة بالبحث
    btnSelectVis.addEventListener('click', () => {
      [...participants.options].forEach(o => {
        if(!o.hidden) o.selected = true;
      });
    });

    // بحث فوري داخل الخيارات (يبحث بالاسم/المركز/المجموعة/ID)
    searchInput.addEventListener('input', () => {
      const q = searchInput.value.trim().toLowerCase();
      [...participants.options].forEach(o => {
        const txt = o.textContent.toLowerCase();
        o.hidden = q && !txt.includes(q);
      });
    });
  })();




(function () {
  const typeSel      = document.getElementById('type');
  const groupWrap    = document.getElementById('groupWrap');
  const centerWrap   = document.getElementById('centerWrap');
  const participants = document.getElementById('participants');

  function toggleByType() {
    const t = typeSel.value;
    groupWrap.classList.toggle('d-none', t !== 'group');
    centerWrap.classList.toggle('d-none', t !== 'center');
  }

  // تنبيه بسيط عند اختيار direct: لا يسمح بأكثر من مستخدمين
  participants.addEventListener('change', function () {
    if (typeSel.value === 'direct' && this.selectedOptions.length > 2) {
      alert('قناة Direct يجب أن تحتوي مشاركين فقط.');
      // إزالة أي زيادات
      while (this.selectedOptions.length > 2) {
        this.selectedOptions[this.selectedOptions.length - 1].selected = false;
      }
    }
  });

  typeSel.addEventListener('change', toggleByType);
  toggleByType(); // أول تحميل

})();
</script>
@endsection
@endsection
