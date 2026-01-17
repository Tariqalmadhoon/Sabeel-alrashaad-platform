@extends('supervisor.master')
@section('title', 'القسم قيد التطوير')

@section('content')
<style>
    /* أنماط تنسيق خاصة بالتنبيه */
    .under-construction-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 70vh;
         animation: fadeIn 0.9s ease-in-out;
    }

    .under-construction-card {
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        padding: 40px;
        max-width: 550px;
        text-align: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .under-construction-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    }

    .under-construction-icon {
        font-size: 4rem;
        color: #059669;
        background: linear-gradient(135deg, #059669, #059669);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: pulse 2.5s infinite;
    }

    .under-construction-title {
        font-weight: 800;
        color: #059669;
        margin-top: 15px;
        font-size: 1.75rem;
    }

    .under-construction-text {
        color: #374151;
        margin-top: 10px;
        font-size: 1rem;
    }

    @keyframes fadeIn {
        0% {
            opacity: 0;
            transform: translateY(30px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.1); opacity: 0.9; }
    }
</style>

<div class="under-construction-wrapper">
    <div class="under-construction-card">
        <i class="bi bi-gear-fill under-construction-icon"></i>
        <h2 class="under-construction-title">القسم قيد التطوير</h2>
        <p class="under-construction-text">
            نعمل حالياً على تحسين هذا القسم لإضافة مزايا جديدة وتجربة استخدام أفضل.
            <br>
            شكرًا لصبرك واهتمامك 🌿
        </p>
    </div>
</div>
@endsection
