@extends('teacher.master')

@section('title', 'سجل تسميع الطلاب حسب مجموعاتك')

@section('content')

<div class="container mt-4">
  <h2 class="mb-4 text-center">سجل تسميع الطلاب في مجموعتك</h2>

  <div class="card">
    <div class="card-header">
      <div class="d-flex flex-wrap gap-2 align-items-end justify-content-between">
        <div class="d-flex flex-wrap gap-2">
          <div>
            <label class="form-label mb-1">بحث عام</label>
            <input id="q" type="text" class="form-control" placeholder="ابحث بالاسم/المجموعة/السورة/الملاحظات…">
          </div>

          <div>
            <label class="form-label mb-1">الحالة</label>
            <select id="status" class="form-select">
              <option value="">الكل</option>
              <option value="جديد">جديد</option>
              <option value="محفوظ">محفوظ</option>
              {{-- إن عندك قيم أخرى أضفها هنا --}}
            </select>
          </div>

          <div>
            <label class="form-label mb-1">التقييم</label>
            <select id="evaluation" class="form-select">
              <option value="">الكل</option>
              <option value="ممتاز">ممتاز</option>
              <option value="جيد جدًا">جيد جدًا</option>
              <option value="جيد">جيد</option>
              <option value="ضعيف">ضعيف</option>
            </select>
          </div>

          <div>
            <label class="form-label mb-1">من تاريخ</label>
            <input id="dateFrom" type="date" class="form-control">
          </div>
          <div>
            <label class="form-label mb-1">إلى تاريخ</label>
            <input id="dateTo" type="date" class="form-control">
          </div>

          <div class="align-self-end">
            <button id="resetFilters" type="button" class="btn btn-outline-secondary">إعادة تعيين</button>
          </div>
        </div>

        <div class="d-flex flex-wrap gap-2">
          <a href="{{ route('teacher.memorization.export.excel') }}" class="btn btn-success">تصدير Excel</a>
          <a href="{{ route('teacher.memorization.export.pdf') }}" class="btn btn-danger">تصدير PDF</a>
        </div>
      </div>
    </div>

    <div class="card-body table-responsive">
      <table class="table table-bordered table-hover text-center" id="datatable">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>اسم الطالب</th>
            <th>المجموعة</th>
            <th>السورة</th>
            <th>من الآية</th>
            <th>إلى الآية</th>
            <th>الحالة</th>
            <th>التقييم</th>
            <th>الملاحظات</th>
            <th>التاريخ</th>
            <th>اليوم</th>
            <th>تاريخ التسجيل</th>
            <th>اجراءات</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($memorizations as $record)
            <tr>
              <td>{{ $record->id }}</td>
              <td>{{ $record->student->name }}</td>
              <td>
                @foreach ($record->student->groupsAsStudent as $group)
                  {{ $group->name }}<br>
                @endforeach
              </td>
              <td>{{ $record->surah }}</td>
              <td>{{ $record->from_verse }}</td>
              <td>{{ $record->to_verse }}</td>
              <td>{{ $record->status == 'new' ? 'جديد' : 'محفوظ' }}</td>
              <td>{{ $record->evaluation_label }}</td>
              <td>{{ $record->notes }}</td>
              <td>{{ \Carbon\Carbon::parse($record->date)->format('Y-m-d') }}</td>
              <td>{{ \Carbon\Carbon::parse($record->date)->translatedFormat('l') }}</td>
              <td>{{ $record->created_at->format('Y-m-d H:i') }}</td>
             <td class="text-nowrap">
    <a href="{{ route('teacher.memorization.edit', $record->id) }}"
       class="btn btn-sm btn-outline-primary me-1"
       title="تعديل">
        <i class="fas fa-edit"></i>
    </a>

    <form action="{{ route('teacher.memorization.destroy', $record->id) }}"
          method="POST"
          class="d-inline"
          onsubmit="return confirm('تأكيد حذف السجل؟');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-outline-danger" title="حذف">
            <i class="fas fa-trash"></i>
        </button>
    </form>
</td>

            </tr>
          @empty
            <tr>
              <td colspan="13" class="text-center">لا توجد سجلات متاحة</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>



 <script>
(function(){
  const $ = (s, r=document) => r.querySelector(s);
  const $$ = (s, r=document) => Array.from(r.querySelectorAll(s));

  const table = $('#datatable');
  if (!table) return;

  const qInput        = $('#q');
  const statusSelect  = $('#status');
  const evalSelect    = $('#evaluation');
  const dateFromInput = $('#dateFrom');
  const dateToInput   = $('#dateTo');
  const resetBtn      = $('#resetFilters');

  // فهارس الأعمدة حسب ترتيب الجدول
  const COLS = {
    id: 0,
    student: 1,
    group: 2,
    surah: 3,
    from: 4,
    to: 5,
    status: 6,
    evaluation: 7,
    notes: 8,
    date: 9,
    day: 10,
    created: 11
  };

  const rows = $$('#datatable tbody tr');

  // Debounce للبحث
  let t;
  const debounce = (fn, d=200) => (...args) => { clearTimeout(t); t = setTimeout(()=>fn(...args), d); };

  function normalize(s){
    return (s||'').toString().toLowerCase().trim();
  }

  function inRange(dateStr, fromStr, toStr){
    if (!fromStr && !toStr) return true;
    const d  = dateStr ? new Date(dateStr) : null;
    if (!d || isNaN(d)) return false;
    if (fromStr){
      const f = new Date(fromStr);
      if (d < f) return false;
    }
    if (toStr){
      const t = new Date(toStr);
      // اجعل النهاية شاملة
      t.setHours(23,59,59,999);
      if (d > t) return false;
    }
    return true;
  }

  function filter(){
    const qVal     = normalize(qInput?.value);
    const stVal    = normalize(statusSelect?.value);
    const evVal    = normalize(evalSelect?.value);
    const fromVal  = dateFromInput?.value || '';
    const toVal    = dateToInput?.value   || '';

    rows.forEach(tr => {
      const tds = tr.children;
      if (!tds || tds.length === 0) return;

      const studentTxt = normalize(tds[COLS.student]?.innerText);
      const groupTxt   = normalize(tds[COLS.group]?.innerText);
      const surahTxt   = normalize(tds[COLS.surah]?.innerText);
      const notesTxt   = normalize(tds[COLS.notes]?.innerText);
      const statusTxt  = normalize(tds[COLS.status]?.innerText);
      const evalTxt    = normalize(tds[COLS.evaluation]?.innerText);
      const dateTxt    = (tds[COLS.date]?.innerText || '').trim(); // تنسيق yyyy-mm-dd من الـ Blade

      // بحث عام: يطابق أي من الحقول (اسم/مجموعة/سورة/ملاحظات)
      const qMatch = !qVal || [studentTxt, groupTxt, surahTxt, notesTxt].some(s => s.includes(qVal));

      // فلتر الحالة/التقييم
      const stMatch = !stVal || statusTxt === stVal;
      const evMatch = !evVal || evalTxt === evVal;

      // نطاق التاريخ
      const dateMatch = inRange(dateTxt, fromVal, toVal);

      tr.style.display = (qMatch && stMatch && evMatch && dateMatch) ? '' : 'none';
    });
  }

  const filterDebounced = debounce(filter, 200);

  // Listeners
  qInput?.addEventListener('input', filterDebounced);
  statusSelect?.addEventListener('change', filter);
  evalSelect?.addEventListener('change', filter);
  dateFromInput?.addEventListener('change', filter);
  dateToInput?.addEventListener('change', filter);

  resetBtn?.addEventListener('click', () => {
    if (qInput) qInput.value = '';
    if (statusSelect) statusSelect.value = '';
    if (evalSelect) evalSelect.value = '';
    if (dateFromInput) dateFromInput.value = '';
    if (dateToInput) dateToInput.value = '';
    filter();
  });

  // تشغيل أولي
  filter();
})();
</script>




@endsection
