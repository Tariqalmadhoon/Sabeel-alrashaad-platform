<?php

// database/migrations/xxxx_xx_xx_xxxxxx_create_drills_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('drills', function (Blueprint $table) {
      $table->id();
      $table->string('title');
      $table->string('skill_tag')->nullable(); // ex: tajweed_tarqiq
      $table->enum('type', ['minimal_pair','rule_quiz','repeat_after','mixed'])->default('minimal_pair');
      $table->unsignedInteger('duration_seconds')->default(120);
      $table->json('visibility')->nullable(); // ex: {"group_ids":[1,2]}
      $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
      $table->timestamps();
    });
  }
  public function down(): void { Schema::dropIfExists('drills'); }
};
