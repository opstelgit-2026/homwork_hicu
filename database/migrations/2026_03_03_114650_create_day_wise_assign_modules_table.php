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
        Schema::create('day_wise_assign_modules', function (Blueprint $table) {
            $table->id();
            $table->integer('day_id')->nullable();
            $table->string('listening_module_id')->nullable();
            $table->string('speaking_module_id')->nullable();
            $table->string('reading_module_id')->nullable();
            $table->string('writing_module_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('day_wise_assign_modules');
    }
};
