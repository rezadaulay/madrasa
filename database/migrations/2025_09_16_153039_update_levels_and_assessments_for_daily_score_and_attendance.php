<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Tambah toggle di level
        Schema::table('levels', function (Blueprint $table) {
            if (!Schema::hasColumn('levels', 'use_daily_score')) {
                $table->boolean('use_daily_score')->default(true)->after('assessment_structure');
            }
        });

        // Tambah kolom nilai & absensi di assessments
        Schema::table('assessments', function (Blueprint $table) {
            if (!Schema::hasColumn('assessments', 'daily_score')) {
                $table->float('daily_score')->nullable()->after('scores');
            }
            if (!Schema::hasColumn('assessments', 'exam_score')) {
                $table->float('exam_score')->nullable()->after('daily_score');
            }
            if (!Schema::hasColumn('assessments', 'average_score')) {
                $table->float('average_score')->nullable()->after('exam_score');
            }

            if (!Schema::hasColumn('assessments', 'attendance_izin')) {
                $table->unsignedInteger('attendance_izin')->default(0)->after('attendance_present');
            }
            if (!Schema::hasColumn('assessments', 'attendance_alpa')) {
                $table->unsignedInteger('attendance_alpa')->default(0)->after('attendance_izin');
            }
        });
    }

    public function down(): void
    {
        Schema::table('levels', function (Blueprint $table) {
            if (Schema::hasColumn('levels', 'use_daily_score')) {
                $table->dropColumn('use_daily_score');
            }
        });

        Schema::table('assessments', function (Blueprint $table) {
            if (Schema::hasColumn('assessments', 'daily_score')) {
                $table->dropColumn('daily_score');
            }
            if (Schema::hasColumn('assessments', 'exam_score')) {
                $table->dropColumn('exam_score');
            }
            if (Schema::hasColumn('assessments', 'average_score')) {
                $table->dropColumn('average_score');
            }
            if (Schema::hasColumn('assessments', 'attendance_izin')) {
                $table->dropColumn('attendance_izin');
            }
            if (Schema::hasColumn('assessments', 'attendance_alpa')) {
                $table->dropColumn('attendance_alpa');
            }
        });
    }
};
