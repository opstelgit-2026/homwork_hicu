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
        Schema::create('writting_questions', function (Blueprint $table) {
            $table->id();
            $table->integer('test_id')->nullable();
            $table->integer('student_id')->nullable();
            $table->longText('task_one')->nullable();
            $table->longText('task_two')->nullable();
            $table->string('task_one_image')->nullable();
            $table->string('task_two_image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('writting_questions');
    }
};
