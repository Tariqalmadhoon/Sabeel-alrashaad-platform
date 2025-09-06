<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('conversations', function (Blueprint $t) {
            // نوع المحادثة
            if (!Schema::hasColumn('conversations', 'type')) {
                $t->enum('type', ['direct','group','center'])->default('group')->after('title');
            }

            // منشئ المحادثة (لو ناقص)
            if (!Schema::hasColumn('conversations', 'created_by')) {
                $t->foreignId('created_by')->nullable()->after('type')
                  ->constrained('users')->nullOnDelete();
            }

            // الربط الاختياري بالسياق
            if (!Schema::hasColumn('conversations', 'center_id')) {
                $t->foreignId('center_id')->nullable()->after('created_by')
                  ->constrained('centers')->nullOnDelete();
            }
            if (!Schema::hasColumn('conversations', 'group_id')) {
                $t->foreignId('group_id')->nullable()->after('center_id')
                  ->constrained('groups')->nullOnDelete();
            }

            // فهرس مساعد
            if (!Schema::hasColumn('conversations', 'center_id') || !Schema::hasColumn('conversations', 'group_id')) {
                $t->index(['center_id', 'group_id']);
            }
        });
    }

    public function down(): void
    {
        Schema::table('conversations', function (Blueprint $t) {
            if (Schema::hasColumn('conversations', 'group_id')) {
                $t->dropForeign(['group_id']); $t->dropColumn('group_id');
            }
            if (Schema::hasColumn('conversations', 'center_id')) {
                $t->dropForeign(['center_id']); $t->dropColumn('center_id');
            }
            if (Schema::hasColumn('conversations', 'created_by')) {
                $t->dropForeign(['created_by']); $t->dropColumn('created_by');
            }
            if (Schema::hasColumn('conversations', 'type')) {
                $t->dropColumn('type');
            }
        });
    }
};
