<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('writing_tests', function (Blueprint $table) {

            /* ---- full JSON per task ---- */
            $table->longText('part_one_feedback')->nullable()->after('part_two_word_count');
            $table->longText('part_two_feedback')->nullable()->after('part_one_feedback');

            /* ---- band scores, kept as real columns so admin lists,
                    averages and sorting work without decoding JSON ---- */
            $table->decimal('part_one_band', 3, 1)->nullable()->after('part_two_feedback');
            $table->decimal('part_two_band', 3, 1)->nullable()->after('part_one_band');
            $table->decimal('overall_band', 3, 1)->nullable()->after('part_two_band');

            /* ---- four criteria per task, for reports and weak-area analysis ---- */
            $table->decimal('part_one_ta', 3, 1)->nullable()->after('overall_band');
            $table->decimal('part_one_cc', 3, 1)->nullable()->after('part_one_ta');
            $table->decimal('part_one_lr', 3, 1)->nullable()->after('part_one_cc');
            $table->decimal('part_one_gra', 3, 1)->nullable()->after('part_one_lr');

            $table->decimal('part_two_ta', 3, 1)->nullable()->after('part_one_gra');
            $table->decimal('part_two_cc', 3, 1)->nullable()->after('part_two_ta');
            $table->decimal('part_two_lr', 3, 1)->nullable()->after('part_two_cc');
            $table->decimal('part_two_gra', 3, 1)->nullable()->after('part_two_lr');

            /* ---- run metadata ---- */
            $table->string('ai_status', 20)->nullable()->after('part_two_gra');
            $table->timestamp('ai_evaluated_at')->nullable()->after('ai_status');

            $table->index('overall_band');
        });
    }

    public function down(): void
    {
        Schema::table('writing_tests', function (Blueprint $table) {
            $table->dropIndex(['overall_band']);
            $table->dropColumn([
                'part_one_feedback', 'part_two_feedback',
                'part_one_band', 'part_two_band', 'overall_band',
                'part_one_ta', 'part_one_cc', 'part_one_lr', 'part_one_gra',
                'part_two_ta', 'part_two_cc', 'part_two_lr', 'part_two_gra',
                'ai_status', 'ai_evaluated_at',
            ]);
        });
    }
};