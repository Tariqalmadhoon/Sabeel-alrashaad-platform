<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('drill_items', function (Blueprint $table) {
      $table->id();
      $table->foreignId('drill_id')->constrained('drills')->cascadeOnDelete();
      $table->unsignedInteger('order')->default(1);
      $table->enum('item_type', ['minimal_pair','rule_quiz','repeat_after']);
      $table->json('content');
      // minimal_pair: {"prompt","options":[...],"answer_index":0}
      // rule_quiz:    {"question","choices":[...],"answer_index":1,"explain":""}
      // repeat_after: {"audio_url","max_seconds":15,"hint":""}
      $table->timestamps();
    });
  }
  public function down(): void { Schema::dropIfExists('drill_items'); }
};
