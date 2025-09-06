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
      <div class="mb-3">
        <label class="form-label">
          المشاركون
          <small class="text-muted d-block">
            Direct: اختر مستخدمين فقط — Group/Center: أي عدد
          </small>
        </label>
        <select name="participants[]" id="participants" multiple size="10"
                class="form-control @error('participants') is-invalid @enderror">
          @foreach($users as $u)
            <option value="{{ $u->id }}"
              @if(collect(old('participants',[]))->contains($u->id)) selected @endif>
              {{ $u->name }} (ID:{{ $u->id }})
            </option>
          @endforeach
        </select>
        @error('participants') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
        @error('participants.*') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
      </div>

      <button class="btn btn-primary">حفظ</button>
      <a href="{{ route('admin.channel.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
  </div>
</div>

{{-- سكربت إظهار/إخفاء الحقول حسب النوع + تنبيه direct --}}
@section('js')
<script>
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
