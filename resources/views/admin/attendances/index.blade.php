@extends('admin.master')

@section('title', 'سجل الحضور')

@section('css')
<style>
#centersAccordion .card-header { background: transparent; }
#centersAccordion .accordion-toggle{
   background-color: #059669; color:#fff!important;
    border-radius:.5rem; position:relative;
}
#centersAccordion .accordion-toggle.collapsed{ background-color: #059669; }
#centersAccordion .acc-icon::after{ content:'+'; font-weight:700; line-height:1; }
#centersAccordion .accordion-toggle:not(.collapsed) .acc-icon::after{ content:'−'; }
#centersAccordion .card{ border-radius:.75rem; overflow:hidden; }
</style>
@endsection

@section('content')
<div class="container">
    <h2 class="mb-3">سجل الحضور</h2>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show text-center mt-3" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card card-statistics h-100">
        <div class="card-body">

            <div id="centersAccordion" role="tablist" aria-multiselectable="true">
                @foreach ($centers as $center)
                    @php
                        $headingId = 'heading-'.$center->id;
                        $collapseId = 'collapse-'.$center->id;
                    @endphp

                    <div class="card mb-2 border-0 shadow-sm">
                        <div class="card-header p-0" role="tab" id="{{ $headingId }}">
                            <a
                                href="#{{ $collapseId }}"
                                class="d-block accordion-toggle px-3 py-2 font-weight-bold text-white collapsed"
                                data-toggle="collapse"
                                data-parent="#centersAccordion"
                                aria-expanded="false"
                                aria-controls="{{ $collapseId }}"
                            >
                                {{ $center->name }}
                                <span class="acc-icon float-left"></span>
                            </a>
                        </div>

                        <div id="{{ $collapseId }}"
                             class="collapse"
                             role="tabpanel"
                             aria-labelledby="{{ $headingId }}"
                             data-parent="#centersAccordion">

                            <div class="card-body">
                                <div class="table-responsive mt-2">
                                    <table class="table center-aligned-table mb-0">
                                        <thead>
                                            <tr class="text-dark">
                                                <th class="text-center">#</th>
                                                <th class="text-center">اسم المجموعة</th>
                                                <th class="text-center">اسم المعلم</th>
                                                <th class="text-center">العمليات</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($center->groups as $group)
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td class="text-center">{{ $group->name }}</td>
                                                    <td class="text-center">{{ $group->teacher->name ?? '-' }}</td>
                                                    <td class="text-center">
                                                        <a href="{{ route('admin.attendances.show', $group->id) }}" class="btn btn-warning btn-sm">قائمة الطلاب</a>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted py-4">لا توجد مجموعات لهذا المركز.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </div>

</div>
@endsection
