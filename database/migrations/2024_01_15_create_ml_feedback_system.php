<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // User feedback on AI detection results
        Schema::create('ai_detection_feedback', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->text('text_sample'); // Anonymized text sample
            $table->float('predicted_score'); // What system predicted
            $table->boolean('user_says_ai'); // User's feedback: true = AI, false = Human
            $table->integer('confidence_rating')->nullable(); // 1-5 stars
            $table->json('detection_indicators')->nullable(); // Which indicators triggered
            $table->string('ip_address')->nullable();
            $table->timestamps();
            
            $table->index(['user_says_ai', 'created_at']);
        });

        // User feedback on plagiarism detection
        Schema::create('plagiarism_feedback', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->text('text_sample');
            $table->float('predicted_score');
            $table->boolean('user_says_plagiarized');
            $table->integer('confidence_rating')->nullable();
            $table->json('matches_found')->nullable();
            $table->string('ip_address')->nullable();
            $table->timestamps();
            
            $table->index(['user_says_plagiarized', 'created_at']);
        });

        // ML Model Performance Metrics
        Schema::create('ml_performance_metrics', function (Blueprint $table) {
            $table->id();
            $table->string('model_type'); // 'ai_detection' or 'plagiarism'
            $table->date('date');
            $table->integer('total_predictions');
            $table->integer('correct_predictions');
            $table->float('accuracy_rate');
            $table->integer('true_positives');
            $table->integer('true_negatives');
            $table->integer('false_positives');
            $table->integer('false_negatives');
            $table->float('precision')->nullable();
            $table->float('recall')->nullable();
            $table->float('f1_score')->nullable();
            $table->json('threshold_adjustments')->nullable();
            $table->timestamps();
            
            $table->unique(['model_type', 'date']);
        });

        // Training data for ML improvement
        Schema::create('ml_training_data', function (Blueprint $table) {
            $table->id();
            $table->string('data_type'); // 'ai_detection' or 'plagiarism'
            $table->text('text_sample');
            $table->boolean('is_positive'); // AI=true/Human=false or Plagiarized=true/Original=false
            $table->json('features')->nullable(); // Extracted features for ML
            $table->float('confidence')->nullable();
            $table->boolean('verified')->default(false); // Admin verified
            $table->integer('feedback_count')->default(1);
            $table->timestamps();
            
            $table->index(['data_type', 'is_positive', 'verified']);
        });

        // Dynamic threshold adjustments
        Schema::create('ml_threshold_config', function (Blueprint $table) {
            $table->id();
            $table->string('model_type');
            $table->string('threshold_name');
            $table->float('current_value');
            $table->float('default_value');
            $table->float('min_value');
            $table->float('max_value');
            $table->integer('adjustment_count')->default(0);
            $table->timestamp('last_adjusted_at')->nullable();
            $table->text('adjustment_reason')->nullable();
            $table->timestamps();
            
            $table->unique(['model_type', 'threshold_name']);
        });

        // User consent for data collection
        Schema::create('ml_user_consent', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->boolean('allow_data_collection')->default(false);
            $table->boolean('allow_anonymized_storage')->default(false);
            $table->boolean('allow_model_training')->default(false);
            $table->timestamp('consented_at')->nullable();
            $table->string('ip_address')->nullable();
            $table->timestamps();
            
            $table->unique('user_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('ml_user_consent');
        Schema::dropIfExists('ml_threshold_config');
        Schema::dropIfExists('ml_training_data');
        Schema::dropIfExists('ml_performance_metrics');
        Schema::dropIfExists('plagiarism_feedback');
        Schema::dropIfExists('ai_detection_feedback');
    }
};
