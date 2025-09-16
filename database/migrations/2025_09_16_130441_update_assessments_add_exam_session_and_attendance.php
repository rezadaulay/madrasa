<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('assessments', function (Blueprint $table) {
            // add exam_session relationship (nullable to avoid breaking old rows)
            if (!Schema::hasColumn('assessments','exam_session_id')) {
                $table->foreignId('exam_session_id')->nullable()->after('id')->constrained('exam_sessions')->nullOnDelete();
            }

            // snapshot attendance fields (so guru bisa adjust later)
            if (!Schema::hasColumn('assessments','attendance_total')) {
                $table->unsignedInteger('attendance_total')->default(0)->after('scores');
                $table->unsignedInteger('attendance_present')->default(0)->after('attendance_total');
                $table->float('attendance_percentage')->nullable()->after('attendance_present');
            }

            // NOTE: if you previously had assessment_template_id and want to remove it,
            // you can drop it later after confirming no dependency. I leave it intact for safety.
        });
    }

    public function down(): void
    {
        Schema::table('assessments', function (Blueprint $table) {
            if (Schema::hasColumn('assessments','exam_session_id')) {
                $table->dropConstrainedForeignId('exam_session_id');
            }
            if (Schema::hasColumn('assessments','attendance_total')) {
                $table->dropColumn(['attendance_total','attendance_present','attendance_percentage']);
            }
        });
    }
};
