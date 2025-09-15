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
        // Hapus kolom assessment_template_id dari assessments
        Schema::table('assessments', function (Blueprint $table) {
            $table->dropForeign(['assessment_template_id']);
            $table->dropColumn('assessment_template_id');
        });

        // Hapus kolom default_weights dari levels
        Schema::table('levels', function (Blueprint $table) {
            $table->dropColumn('default_weights');
            $table->json('assessment_structure')->nullable()->after('description');
        });

        // Drop assessment_templates table
        Schema::dropIfExists('assessment_templates');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assessments', function (Blueprint $table) {
            $table->foreignId('assessment_template_id')->constrained()->cascadeOnDelete();
        });

        Schema::table('levels', function (Blueprint $table) {
            $table->json('default_weights')->nullable();
            $table->dropColumn('assessment_structure');
        });

        Schema::create('assessment_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('level_id')->constrained()->cascadeOnDelete();
            $table->foreignId('period_id')->nullable()->constrained()->nullOnDelete();
            $table->json('structure');
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }
};
