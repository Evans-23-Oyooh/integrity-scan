<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('form_collaborators', function (Blueprint $table) {
            $table->id();
            $table->uuid('form_id');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('role', ['editor', 'viewer'])->default('editor');
            $table->timestamps();
            
            $table->foreign('form_id')->references('id')->on('forms')->onDelete('cascade');
            $table->unique(['form_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_collaborators');
    }
};
