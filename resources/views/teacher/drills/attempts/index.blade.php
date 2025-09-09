 @extends('teacher.master')
@section('title','محاولات الطلاب')

@section('content')
<div class="container mt-4">
  <h4 class="mb-3">محاولات — {{ $drill->title }}</h4>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>الطالب</th>
        <th>النتيجة</th>
        <th>الحالة</th>
        <th>المدة (ث)</th>
        <th>فتح</th>
      </tr>
    </thead>
    <tbody>
      @foreach($attempts as $a)
        <tr>
          <td>{{ $a->student->name ?? 'طالب' }}</td>
          <td>{{ $a->score_raw }} / {{ $a->score_max }}</td>
          <td>{{ $a->status }}</td>
          <td>{{ $a->duration_seconds }}</td>
          <td><a class="btn btn-sm btn-outline-primary" href="{{ route('teacher.drills.attempts.show',$a) }}">عرض</a></td>
        </tr>
      @endforeach
    </tbody>
  </table>
  {{ $attempts->links() }}
</div>
@endsection
