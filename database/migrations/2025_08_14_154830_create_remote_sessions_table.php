<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('remote_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete(); // المعلم المنشئ
            $table->string('title');
            $table->dateTime('start_time');
            $table->integer('duration')->default(60);

            $table->string('meeting_id')->nullable();
            $table->text('start_url')->nullable(); // للمعلم
            $table->text('join_url');              // للطلاب

            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('remote_sessions');
    }
};
