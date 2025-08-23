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
        Schema::create('memorizations', function (Blueprint $table) {
    $table->id();
    $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
    $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');
    $table->string('surah');
    $table->integer('from_verse');
    $table->integer('to_verse');
    $table->enum('status', ['new', 'memorized', 'review'])->default('new');
    $table->text('notes')->nullable();
    $table->date('date');
    $table->enum('evaluation',['good', 'verygood', 'excellent', 'weak'])->nullable(); // تقييم من 1 إلى 10
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('memorizations');
    }
};
