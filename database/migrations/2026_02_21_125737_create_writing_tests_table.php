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
        Schema::create('writing_tests', function (Blueprint $table) {
            $table->id();
            $table->integer('test_id')->nullable();
            $table->integer('test_type_id')->nullable();
            $table->integer('student_id')->nullable();
            $table->longText('part_one_attempted')->nullable();
            $table->longText('part_two_attempted')->nullable();
            $table->integer('part_one_word_count')->nullable();
            $table->integer('part_two_word_count')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('writing_tests');
    }
};
