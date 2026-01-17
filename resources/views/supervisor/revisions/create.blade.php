@extends('supervisor.master')
@section('title', 'إضافة مراجعة — قيد التطوير')

@section('content')
<style>
    .under-construction-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 70vh;
        animation: fadeIn 1s ease-in-out;
    }

    .under-construction-card {
        background: #ffffff;
        border-radius: 22px;
        box-shadow: 0 8px 28px rgba(5, 150, 105, 0.12);
        padding: 45px;
        max-width: 550px;
        text-align: center;
        transition: all 0.3s ease-in-out;
        border: 1px solid #d1fae5;
    }

    .under-construction-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 14px 35px rgba(5, 150, 105, 0.15);
    }

    .under-construction-icon {
        font-size: 4rem;
        background: linear-gradient(135deg, #059669, #059669);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: pulse 2.3s infinite;
    }

    .under-construction-title {
        font-weight: 800;
        color: #059669;
        margin-top: 15px;
        font-size: 1.75rem;
    }

    .under-construction-text {
        color: #374151;
        margin-top: 12px;
        font-size: 1rem;
        line-height: 1.6;
    }

    @keyframes fadeIn {
        0% { opacity: 0; transform: translateY(30px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.1); opacity: 0.9; }
    }
</style>

<div class="under-construction-wrapper">
    <div class="under-construction-card">
        <i class="bi bi-clipboard-check under-construction-icon"></i>
        <h2 class="under-construction-title">ميزة إضافة المراجعة قيد التطوير</h2>
        <p class="under-construction-text">
            نعمل حالياً على تطوير واجهة إضافة المراجعة لتسهيل تقييم الطلاب ومتابعة أدائهم بشكل أفضل.
            <br>
            شكرًا لصبرك وتفهمك 🌿
        </p>
    </div>
</div>
@endsection
