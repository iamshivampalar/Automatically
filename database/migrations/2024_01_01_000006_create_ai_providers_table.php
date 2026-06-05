<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ai_providers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('provider', ['openai', 'gemini', 'claude', 'openrouter']);
            $table->text('api_key');
            $table->string('model');
            $table->boolean('is_active')->default(true);
            $table->boolean('is_fallback')->default(false);
            $table->integer('priority')->default(0);
            $table->integer('max_tokens')->default(4096);
            $table->decimal('temperature', 3, 2)->default(0.7);
            $table->integer('rate_limit_per_minute')->default(60);
            $table->timestamps();

            $table->index('provider');
            $table->index('is_active');
            $table->index('priority');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_providers');
    }
};
