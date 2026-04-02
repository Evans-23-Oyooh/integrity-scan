<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Check if table exists and add new columns if needed
        if (Schema::hasTable('text_summaries')) {
            Schema::table('text_summaries', function (Blueprint $table) {
                if (!Schema::hasColumn('text_summaries', 'method')) {
                    $table->string('method')->default('extractive')->after('compression_ratio');
                }
                if (!Schema::hasColumn('text_summaries', 'quality_score')) {
                    $table->float('quality_score')->default(0)->after('method');
                }
                if (!Schema::hasColumn('text_summaries', 'keywords')) {
                    $table->json('keywords')->nullable()->after('quality_score');
                }
                if (!Schema::hasColumn('text_summaries', 'statistics')) {
                    $table->json('statistics')->nullable()->after('keywords');
                }
            });
        } else {
            // Create table if it doesn't exist
            Schema::create('text_summaries', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->longText('original_text');
                $table->longText('summary');
                $table->float('compression_ratio')->default(0);
                $table->string('method')->default('extractive');
                $table->float('quality_score')->default(0);
                $table->json('keywords')->nullable();
                $table->json('statistics')->nullable();
                $table->timestamps();

                $table->index('user_id');
                $table->index('created_at');
            });
        }
    }

    public function down(): void
    {
        Schema::table('text_summaries', function (Blueprint $table) {
            $table->dropColumn(['method', 'quality_score', 'keywords', 'statistics']);
        });
    }
};
