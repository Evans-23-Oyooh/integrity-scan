<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('speech_transcriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->longText('transcript');
            $table->string('language')->default('en-US');
            $table->float('confidence')->default(0);
            $table->string('provider')->default('unknown');
            $table->float('duration')->default(0);
            $table->integer('word_count')->default(0);
            $table->json('metadata')->nullable();
            $table->timestamp('edited_at')->nullable();
            $table->timestamps();

            $table->index('user_id');
            $table->index('language');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('speech_transcriptions');
    }
};
