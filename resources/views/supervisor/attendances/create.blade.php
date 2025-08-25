@extends('supervisor.master')

@section('title', 'إضافة حضور')

@section('content')
<div class="container py-4">
    <h3 class="mb-3">إضافة حضور</h3>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <div class="fw-bold mb-1">تحقّق من الأخطاء التالية:</div>
            <ul class="mb-0">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($groups->isEmpty())
        <div class="alert alert-info">لا توجد مجموعات متاحة لإدخال الحضور.</div>
    @else
    <form method="POST" action="{{ route('supervisor.attendances.store') }}" id="attendanceForm">
        @csrf

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label">المجموعة</label>
                <select name="group_id" id="groupSelect" class="form-control" required>
                    <option value="" disabled {{ old('group_id') ? '' : 'selected' }}>اختر مجموعة</option>
                    @foreach ($groups as $g)
                        <option value="{{ $g->id }}" {{ old('group_id') == $g->id ? 'selected' : '' }}>
                            {{ $g->name }} @if($g->center) ({{ $g->center->name }}) @endif
                        </option>
                    @endforeach
                </select>
                @error('group_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">التاريخ</label>
                <input type="date" name="date" class="form-control"
                       value="{{ old('date', now()->toDateString()) }}" required>
                @error('date') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="d-flex align-items-center gap-2 mb-2">
            <button type="button" class="btn btn-outline-success btn-sm" id="btnAllPresent">تعيين الجميع "حاضر"</button>
            <button type="button" class="btn btn-outline-secondary btn-sm" id="btnClear">مسح الاختيارات</button>
        </div>

        <div class="table-responsive mb-3">
            <table class="table table-bordered align-middle" id="studentsTable">
                <thead>
                    <tr class="text-nowrap">
                        <th style="width:60px">#</th>
                        <th>اسم الطالب</th>
                        <th style="width:210px">الحالة</th>
                        <th>ملاحظات</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- يُملأ ديناميكيًا عبر JS حسب المجموعة --}}
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-primary">حفظ الحضور</button>
        </div>
    </form>
    @endif
</div>


{{-- جهّز بيانات المجموعات والطلاب للـJS (قادمة من الكنترولر كمتغيّر بسيط) --}}
<script>
    // مصفوفة مبسطة من الكنترولر: [{id, name, students:[{id, name}, ...]}]
    const groupsData = @json($groupsData);

    const arabicStatus = {
        present: 'حاضر',
        absent: 'غائب',
        late: 'متأخر',
        excused: 'بعذر'
    };

    const groupSelect   = document.getElementById('groupSelect');
    const studentsTbody = document.querySelector('#studentsTable tbody');
    const btnAllPresent = document.getElementById('btnAllPresent');
    const btnClear      = document.getElementById('btnClear');

    function buildRow(i, student) {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td class="text-center">${i+1}
                <input type="hidden" name="records[${i}][student_id]" value="${student.id}">
            </td>
            <td>${student.name}</td>
            <td>
                <select class="form-control" name="records[${i}][status]" required>
                    <option value="present">${arabicStatus.present}</option>
                    <option value="absent">${arabicStatus.absent}</option>
                    <option value="late">${arabicStatus.late}</option>
                    <option value="excused">${arabicStatus.excused}</option>
                </select>
            </td>
            <td>
                <input type="text" class="form-control" name="records[${i}][notes]" placeholder="ملاحظات (اختياري)">
            </td>
        `;
        return tr;
    }

    function renderStudents(groupId) {
        studentsTbody.innerHTML = '';
        const group = groupsData.find(g => g.id == groupId);
        if (!group) return;

        if (!group.students || group.students.length === 0) {
            studentsTbody.innerHTML = `<tr>
                <td colspan="4" class="text-center text-muted">لا يوجد طلاب مسجلون في هذه المجموعة.</td>
            </tr>`;
            return;
        }

        group.students.forEach((st, idx) => studentsTbody.appendChild(buildRow(idx, st)));
    }

    // أزرار مساعدة
    btnAllPresent?.addEventListener('click', () => {
        studentsTbody.querySelectorAll('select[name$="[status]"]').forEach(sel => sel.value = 'present');
    });

    btnClear?.addEventListener('click', () => {
        studentsTbody.querySelectorAll('select[name$="[status]"]').forEach(sel => sel.selectedIndex = 0);
        studentsTbody.querySelectorAll('input[name$="[notes]"]').forEach(inp => inp.value = '');
    });

    // عند تغيير المجموعة
    groupSelect?.addEventListener('change', (e) => renderStudents(e.target.value));

    // إعادة العرض إذا كان هناك old('group_id')
    @if(old('group_id'))
        renderStudents({{ (int) old('group_id') }});
    @endif
</script>
@endsection
