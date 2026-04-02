<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feature_usage', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('feature_key');
            $table->integer('usage_count')->default(1);
            $table->date('usage_date');
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'feature_key', 'usage_date']);
            $table->index('user_id');
            $table->index('feature_key');
            $table->index('usage_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feature_usage');
    }
};
