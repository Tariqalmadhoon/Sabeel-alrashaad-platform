<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('student_drill_items', function (Blueprint $table) {
      $table->id();
      $table->foreignId('attempt_id')->constrained('student_drill_attempts')->cascadeOnDelete();
      $table->foreignId('drill_item_id')->constrained('drill_items')->cascadeOnDelete();
      $table->json('answer_payload')->nullable(); // {"selected_index":1} أو {"audio_path": "...", "length": 12}
      $table->unsignedInteger('score')->default(0);
      $table->unsignedInteger('score_max')->default(1);
      $table->text('teacher_notes')->nullable();
      $table->enum('review_status', ['auto','pending_review','reviewed'])->default('auto');
      $table->timestamps();
    });
  }
  public function down(): void { Schema::dropIfExists('student_drill_items'); }
};
