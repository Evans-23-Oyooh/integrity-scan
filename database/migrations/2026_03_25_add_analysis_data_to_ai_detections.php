<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('a_i_detections', function (Blueprint $table) {
            if (!Schema::hasColumn('a_i_detections', 'analysis_data')) {
                $table->json('analysis_data')->nullable()->after('is_ai_generated');
            }
            if (!Schema::hasColumn('a_i_detections', 'status')) {
                $table->enum('status', ['pending', 'processing', 'completed', 'failed'])->default('completed')->after('analysis_data');
            }
        });
    }

    public function down(): void
    {
        Schema::table('a_i_detections', function (Blueprint $table) {
            if (Schema::hasColumn('a_i_detections', 'analysis_data')) {
                $table->dropColumn('analysis_data');
            }
            if (Schema::hasColumn('a_i_detections', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
