<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();

            // من أنشأ التقرير (معلّم غالبًا)
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();

            // يراجع ويعتمد (يُملأ عند الاعتماد/الرفض)
            $table->foreignId('supervisor_id')->nullable()->constrained('users')->nullOnDelete();

            // ربط اختياري بمركز/مجموعة
            $table->foreignId('center_id')->nullable()->constrained('centers')->nullOnDelete();
            $table->foreignId('group_id')->nullable()->constrained('groups')->nullOnDelete();

            // نوع التقرير + الفترة
            $table->enum('type', ['weekly','monthly','incident','term'])->default('weekly');
            $table->date('period_start')->nullable();
            $table->date('period_end')->nullable();

            // عنوان/نص
            $table->string('title');
            $table->text('body')->nullable();

            // الحالة
            $table->enum('status', ['pending','approved','rejected'])->default('pending');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();

            // ملاحظات المشرف عند الرفض/المراجعة
            $table->text('review_notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('reports');
    }
};
