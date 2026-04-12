<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tts_generations')) {
            Schema::create('tts_generations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->text('text');
                $table->string('voice_id')->nullable();
                $table->string('voice_name')->nullable();
                $table->string('filename')->nullable();
                $table->string('provider')->default('browser');
                $table->integer('character_count')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tts_generations');
    }
};
