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
        Schema::table('centers', function (Blueprint $table) {
                Schema::table('centers', function (Blueprint $table) {
            if (Schema::hasColumn('centers', 'user_id')) {
                $table->dropForeign(['user_id']); // إذا كان فيه foreign key
                $table->dropColumn('user_id');
            }
        });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('centers', function (Blueprint $table) {
                 $table->unsignedBigInteger('user_id')->nullable()->after('supervisor_id');

            // Optional foreign key if needed again later
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }
};
