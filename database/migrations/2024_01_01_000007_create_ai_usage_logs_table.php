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
        Schema::create('ai_usage_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ai_provider_id')->constrained()->cascadeOnDelete();
            $table->foreignId('raw_notification_id')->nullable()->constrained()->cascadeOnDelete();
            $table->integer('request_tokens')->default(0);
            $table->integer('response_tokens')->default(0);
            $table->integer('total_tokens')->default(0);
            $table->decimal('cost_estimate', 10, 6)->default(0);
            $table->integer('response_time_ms')->default(0);
            $table->enum('status', ['success', 'failed', 'timeout']);
            $table->text('error_message')->nullable();
            $table->timestamp('created_at')->nullable();

            $table->index('ai_provider_id');
            $table->index('status');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_usage_logs');
    }
};
