@extends('admin.master')
@section('title','تفاصيل الطلب #'.$req->id)

@section('content')
@if(session('ok')) <div class="alert alert-success">{{ session('ok') }}</div> @endif

<div class="card shadow-sm mb-3">
  <div class="card-header  text-white" style="background-color: #26b45a" >بيانات الطلب</div>
  <div class="card-body">
    <div><strong>المعلم:</strong> {{ $req->teacher?->name }}</div>
    <div><strong>النوع:</strong> {{ $req->type }}</div>
    <div><strong>المجموعة:</strong> {{ $req->group?->name ?? '-' }}</div>
    <div><strong>القناة:</strong> {{ $req->conversation?->title ?? '-' }}</div>
    <div><strong>ملاحظة المعلّم:</strong> {{ $req->note ?? '-' }}</div>
  </div>
</div>

<div class="card shadow-sm mb-3">
  <div class="card-header">الطلاب المطلوب دمجهم</div>
  <div class="card-body">
    <ul class="list-group">
      @foreach($req->items as $it)
        <li class="list-group-item d-flex justify-content-between align-items-center">
          {{ $it->student?->name }}
          <span style="color: #fff" class="badge text-bg-{{ $it->status==='pending'?'warning':($it->status==='approved'?'success':'danger') }}">{{ $it->status }}</span>
        </li>
      @endforeach
    </ul>
  </div>
</div>

<form method="post" action="{{ route('admin.channel_requests.approve',$req->id) }}" class="mb-2">
  @csrf
  <div class="mb-2">
    <textarea name="note" class="form-control" placeholder="ملاحظة قرار (اختياري)"></textarea>
  </div>
  <button class="btn btn-success">اعتماد الطلب وتنفيذه</button>
</form>

<form method="post" action="{{ route('admin.channel_requests.reject',$req->id) }}">
  @csrf
  <div class="mb-2">
    <textarea name="note" class="form-control" placeholder="سبب الرفض (اختياري)"></textarea>
  </div>
  <button class="btn btn-outline-danger">رفض الطلب</button>
</form>
@endsection
