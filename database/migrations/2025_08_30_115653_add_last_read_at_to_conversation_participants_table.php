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
    Schema::table('conversation_participants', function (Blueprint $table) {
        $table->timestamp('last_read_at')->nullable()->after('user_id');
        // إن عندك soft deletes أو timestamps، خلّي الترتيب حسب جدولك
    });
}

public function down(): void
{
    Schema::table('conversation_participants', function (Blueprint $table) {
        $table->dropColumn('last_read_at');
    });
}
};
