<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('day_wise_assign_modules', function (Blueprint $table) {
            $table->unsignedBigInteger('batch_id')->nullable()->after('id');
            $table->dateTime('start_time')->nullable()->after('writing_module_id');
            $table->dateTime('end_time')->nullable()->after('start_time');
            $table->tinyInteger('status')->default(1)->after('end_time'); // 1 = on, 0 = manually off
            $table->index(['batch_id', 'day_id']);
        });
    }

    public function down(): void
    {
        Schema::table('day_wise_assign_modules', function (Blueprint $table) {
            $table->dropIndex(['batch_id', 'day_id']);
            $table->dropColumn(['batch_id', 'start_time', 'end_time', 'status']);
        });
    }
};