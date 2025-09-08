<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('student_drill_attempts', function (Blueprint $table) {
      $table->id();
      $table->foreignId('drill_id')->constrained('drills')->cascadeOnDelete();
      $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
      $table->unsignedInteger('score_raw')->default(0);
      $table->unsignedInteger('score_max')->default(0);
      $table->unsignedInteger('duration_seconds')->default(0);
      $table->enum('status', ['submitted','in_review','graded'])->default('submitted');
      $table->timestamps();
      $table->index(['drill_id','student_id']);
    });
  }
  public function down(): void { Schema::dropIfExists('student_drill_attempts'); }
};
