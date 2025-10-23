<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('channel_requests', function (Blueprint $t) {
            $t->id();
            $t->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('group_id')->nullable()->constrained()->cascadeOnDelete();
            $t->foreignId('conversation_id')->nullable()->constrained('conversations')->cascadeOnDelete(); // اختياري لو دمج بقناة موجودة
            $t->enum('type', ['create_group_channel','merge_into_channel']);
            $t->enum('status', ['pending','approved','rejected'])->default('pending');
            $t->text('note')->nullable();
            $t->text('admin_decision_note')->nullable();
            $t->timestamps();
        });

        Schema::create('channel_request_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('channel_request_id')->constrained()->cascadeOnDelete();
            $t->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $t->enum('status', ['pending','approved','rejected'])->default('pending');
            $t->string('reason')->nullable();
            $t->timestamps();

            $t->unique(['channel_request_id','student_id']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('channel_request_items');
        Schema::dropIfExists('channel_requests');
    }
};
