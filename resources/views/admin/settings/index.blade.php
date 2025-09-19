{{-- resources/views/admin/settings/index.blade.php --}}
@extends('admin.master')

@section('title', 'الإعدادات')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">الإعدادات العامة</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <ul class="nav nav-tabs" id="settingsTab" role="tablist">
            <li class="nav-item"">
                <a class="nav-link active" id="general-tab" data-toggle="tab" href="#general" role="tab"   style="color: black" >عام</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="centers-tab" data-toggle="tab" href="#centers" role="tab" style="color: black">المراكز</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="meetings-tab" data-toggle="tab" href="#meetings" role="tab" style="color: black">الاجتماعات</a>
            </li>
        </ul>

        <div class="tab-content mt-4" id="settingsTabContent">
            {{-- التبويب الأول: عام --}}
            <div class="tab-pane fade show active" id="general" role="tabpanel">
                <div class="form-group">
                    <label>اسم المنصة</label>
                    <input type="text" name="site_name" class="form-control" value="{{ $settings['site_name'] ?? '' }}">
                </div>
                <div class="form-group">
                    <label>الشعار</label>
                    <input type="file" name="site_logo" class="form-control-file">
                </div>
                <div class="form-group">
                    <label>اللغة الافتراضية</label>
                    <select name="default_lang" class="form-control">
                        <option value="ar" {{ ($settings['default_lang'] ?? '') == 'ar' ? 'selected' : '' }}>العربية</option>
                        <option value="en" {{ ($settings['default_lang'] ?? '') == 'en' ? 'selected' : '' }}>English</option>
                    </select>
                </div>
            </div>

            {{-- التبويب الثاني: المراكز --}}
            <div class="tab-pane fade" id="centers" role="tabpanel">
                <div class="form-group">
                    <label>الحد الأقصى للطلاب/المجموعة</label>
                    <input type="number" name="max_students_group" class="form-control" value="{{ $settings['max_students_group'] ?? '' }}">
                </div>
            </div>

            {{-- التبويب الثالث: الاجتماعات --}}
            <div class="tab-pane fade" id="meetings" role="tabpanel">
                <div class="form-group">
                    <label>مزوّد الاجتماعات الافتراضي</label>
                    <select name="meeting_provider" class="form-control">
                        <option value="zoom" {{ ($settings['meeting_provider'] ?? '') == 'zoom' ? 'selected' : '' }}>Zoom</option>
                        <option value="jitsi" {{ ($settings['meeting_provider'] ?? '') == 'jitsi' ? 'selected' : '' }}>Jitsi</option>
                        <option value="google" {{ ($settings['meeting_provider'] ?? '') == 'google' ? 'selected' : '' }}>Google Meet</option>
                    </select>
                </div>
            </div>
        </div>

        <button class="btn btn-primary mt-3">حفظ الإعدادات</button>
    </form>
</div>
@endsection
