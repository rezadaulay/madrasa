<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('exam_sessions', function (Blueprint $table) {
            if (!Schema::hasColumn('exam_sessions', 'level_id')) {
                $table->foreignId('level_id')
                    ->after('class_id')
                    ->constrained('levels')
                    ->cascadeOnDelete();
            }
        });

        Schema::table('assessments', function (Blueprint $table) {
            if (!Schema::hasColumn('assessments', 'level_id')) {
                $table->foreignId('level_id')
                    ->after('class_id')
                    ->constrained('levels')
                    ->cascadeOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('exam_sessions', function (Blueprint $table) {
            if (Schema::hasColumn('exam_sessions', 'level_id')) {
                $table->dropConstrainedForeignId('level_id');
            }
        });

        Schema::table('assessments', function (Blueprint $table) {
            if (Schema::hasColumn('assessments', 'level_id')) {
                $table->dropConstrainedForeignId('level_id');
            }
        });
    }
};
