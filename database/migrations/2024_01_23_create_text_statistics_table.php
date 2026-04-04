<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('text_statistics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->longText('text');
            $table->integer('word_count')->default(0);
            $table->integer('character_count')->default(0);
            $table->integer('sentence_count')->default(0);
            $table->integer('paragraph_count')->default(0);
            $table->float('avg_word_length')->default(0);
            $table->float('avg_sentence_length')->default(0);
            $table->float('flesch_reading_ease')->default(0);
            $table->float('flesch_kincaid_grade')->default(0);
            $table->float('gunning_fog_index')->default(0);
            $table->float('smog_index')->default(0);
            $table->float('coleman_liau_index')->default(0);
            $table->json('statistics')->nullable();
            $table->timestamps();

            $table->index('user_id');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('text_statistics');
    }
};
