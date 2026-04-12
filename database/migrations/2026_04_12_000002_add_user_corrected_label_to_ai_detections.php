<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ai_detections') && !Schema::hasColumn('ai_detections', 'user_corrected_label')) {
            Schema::table('ai_detections', function (Blueprint $table) {
                $table->tinyInteger('user_corrected_label')->nullable()->after('is_ai_generated');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('ai_detections') && Schema::hasColumn('ai_detections', 'user_corrected_label')) {
            Schema::table('ai_detections', function (Blueprint $table) {
                $table->dropColumn('user_corrected_label');
            });
        }
    }
};
