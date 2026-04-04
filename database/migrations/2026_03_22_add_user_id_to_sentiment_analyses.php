<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('sentiment_analyses') && !Schema::hasColumn('sentiment_analyses', 'user_id')) {
            Schema::table('sentiment_analyses', function (Blueprint $table) {
                $table->foreignId('user_id')->constrained()->onDelete('cascade')->after('id');
                $table->index('user_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('sentiment_analyses') && Schema::hasColumn('sentiment_analyses', 'user_id')) {
            Schema::table('sentiment_analyses', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            });
        }
    }
};
