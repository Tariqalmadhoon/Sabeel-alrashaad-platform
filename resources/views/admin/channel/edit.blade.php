 @extends('admin.master')
@section('title','تعديل القناة')

@section('content')
<div class="card">
  <div class="card-header">تعديل القناة: {{ $conversation->title }}</div>
  <div class="card-body">
    <form action="{{ route('admin.channel.update', ['channel' => $conversation->id]) }}" method="POST">
      @csrf
      @method('PUT')

      {{-- العنوان --}}
      <div class="mb-3">
        <label class="form-label">اسم القناة</label>
        <input type="text" name="title"
               value="{{ old('title', $conversation->title) }}"
               class="form-control @error('title') is-invalid @enderror">
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      {{-- النوع (للعرض فقط) --}}
      <div class="mb-3">
        <label class="form-label">النوع</label>
        <input class="form-control" value="{{ strtoupper($conversation->type) }}" disabled>
        <small class="text-muted">لا يمكن تغيير النوع بعد الإنشاء.</small>
      </div>

      {{-- المشاركون --}}
      <div class="mb-3">
        <label class="form-label">
          المشاركون
          @if($conversation->type === 'direct')
            <small class="text-muted d-block">Direct: اختر مستخدمين فقط</small>
          @endif
        </label>
        <select name="participants[]" id="participants" multiple size="10"
                class="form-control @error('participants') is-invalid @enderror">
          @php $selected = old('participants', $conversation->users->pluck('id')->all()); @endphp
          @foreach($users as $u)
            <option value="{{ $u->id }}" @selected(in_array($u->id, $selected))>
              {{ $u->name }} (ID:{{ $u->id }})
            </option>
          @endforeach
        </select>
        @error('participants') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
        @error('participants.*') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
      </div>

      <button class="btn btn-primary">حفظ التغييرات</button>
      <a href="{{ route('admin.channel.index') }}" class="btn btn-secondary">رجوع</a>
    </form>
  </div>
</div>

@push('scripts')
@if($conversation->type === 'direct')
<script>
document.getElementById('participants').addEventListener('change', function () {
  while (this.selectedOptions.length > 2) {
    this.selectedOptions[this.selectedOptions.length - 1].selected = false;
    alert('قناة Direct يجب أن تحتوي مشاركين فقط.');
  }
});
</script>
@endif
@endpush
@endsection
