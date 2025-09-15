<?php


 use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->string('slug')->unique();
            $table->string('summary', 300)->nullable();
            $table->text('body');                          // نص الخبر
            $table->foreignId('author_id')->constrained('users')->cascadeOnDelete();
            $table->boolean('is_published')->default(false)->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->boolean('is_pinned')->default(false)->index(); // تثبيت بالأعلى
            $table->string('visibility')->default('public');       // public|teachers|students|admins
            $table->string('cover_path')->nullable();              // صورة اختيارية
            $table->json('tags')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['is_published','is_pinned','published_at']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('news');
    }
};
