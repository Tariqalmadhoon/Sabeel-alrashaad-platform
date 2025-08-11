<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('memorizations', function (Blueprint $table) {
            $table->enum('evaluation', ['good','verygood','excellent','weak'])
                  ->nullable()
                  ->change();
        });
    }
    public function down(): void {
        Schema::table('memorizations', function (Blueprint $table) {
            $table->integer('evaluation')->nullable()->change();
        });
    }
};
