<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('sentiment_analyses')) {
            Schema::table('sentiment_analyses', function (Blueprint $table) {
                if (!Schema::hasColumn('sentiment_analyses', 'polarity_score')) {
                    $table->float('polarity_score')->default(0)->after('neutral_score');
                }
                if (!Schema::hasColumn('sentiment_analyses', 'subjectivity_score')) {
                    $table->float('subjectivity_score')->default(0)->after('polarity_score');
                }
                if (!Schema::hasColumn('sentiment_analyses', 'aspects')) {
                    $table->json('aspects')->nullable()->after('subjectivity_score');
                }
                if (!Schema::hasColumn('sentiment_analyses', 'context_aware_score')) {
                    $table->float('context_aware_score')->default(0)->after('aspects');
                }
                if (!Schema::hasColumn('sentiment_analyses', 'intensity')) {
                    $table->string('intensity')->default('low')->after('context_aware_score');
                }
            });
        } else {
            Schema::create('sentiment_analyses', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->longText('text');
                $table->string('sentiment');
                $table->float('positive_score')->default(0);
                $table->float('negative_score')->default(0);
                $table->float('neutral_score')->default(0);
                $table->float('confidence')->default(0);
                $table->string('dominant_emotion')->default('neutral');
                $table->json('emotion_scores')->nullable();
                $table->float('polarity_score')->default(0);
                $table->float('subjectivity_score')->default(0);
                $table->json('aspects')->nullable();
                $table->float('context_aware_score')->default(0);
                $table->string('intensity')->default('low');
                $table->timestamps();

                $table->index('user_id');
                $table->index('sentiment');
                $table->index('created_at');
            });
        }
    }

    public function down(): void
    {
        Schema::table('sentiment_analyses', function (Blueprint $table) {
            $table->dropColumn([
                'polarity_score',
                'subjectivity_score',
                'aspects',
                'context_aware_score',
                'intensity',
            ]);
        });
    }
};
