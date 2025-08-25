@extends('supervisor.master')

@section('title', 'إضافة مجموعة')

@section('content')
    <div class="container">
        <h2>إضافة مجموعة جديدة</h2>
        @if ($errors->any())
            <div class="alert alert-danger animate__animated animate__shakeX">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form method="POST" action="{{ route('supervisor.groups.store') }}">
            @csrf

            <div class="form-group">
                <label>اسم المجموعة</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <h1>{{ Auth::user()->centers }}</h1>

            <div class="form-group">
                <label>المركز</label>

                @if ($centers->isEmpty())
                    <select name="" class="form-control" required>
                        <option value="" style="color: red">لايوجد مركز
                        </option>

                    </select>
                @else
                    <select name="center_id" class="form-control" required>
                        @foreach ($centers as $center)
                            <option value="{{ $center->id }}">{{ $center->name }}</option>
                        @endforeach
                    </select>
                @endif
            </div>


            <div class="form-group">
                <label>المعلم</label>
                @if ($teachers->isEmpty())
                    <select name="" class="form-control" required>
                        <option value="" style="color: red">جميع المعلمين مرتبطين بمجموعة ولا يوجد حاليا معلم متاح
                        </option>

                    </select>
                @else
                    <select name="teacher_id" class="form-control" required>
                        @foreach ($teachers as $teacher)
                            <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                        @endforeach
                    </select>
                @endif
            </div>


            <div class="form-group">
                <label>المستوى</label>
                <input type="number" name="level" class="form-control">
            </div>

            <div class="form-group">
                <label>وقت البداية</label>
                <input type="time" name="start_time" class="form-control">
            </div>

            <div class="form-group">
                <label>وقت النهاية</label>
                <input type="time" name="end_time" class="form-control">
            </div>

            <div class="form-group">
                <label>أيام المجموعة</label><br>
                @foreach (['السبت', 'الأحد', 'الإثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة'] as $day)
                    <label class="mr-2">
                        <input type="checkbox" name="days[]" value="{{ $day }}"> {{ $day }}
                    </label>
                @endforeach
            </div>

            <button type="submit" class="btn btn-primary">حفظ</button>
        </form>
    </div>
@endsection
