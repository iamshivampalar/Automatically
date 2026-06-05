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
        Schema::create('processed_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('raw_notification_id')->constrained()->cascadeOnDelete();
            $table->string('recruitment_name');
            $table->string('organization');
            $table->string('advertisement_number')->nullable();
            $table->integer('vacancy_count')->nullable();
            $table->text('qualification')->nullable();
            $table->string('age_limit')->nullable();
            $table->string('salary')->nullable();
            $table->json('application_fee')->nullable();
            $table->json('important_dates')->nullable();
            $table->text('selection_process')->nullable();
            $table->string('official_website')->nullable();
            $table->text('apply_online_link')->nullable();
            $table->text('notification_pdf_link')->nullable();
            $table->string('ai_provider_used')->nullable();
            $table->string('ai_model_used')->nullable();
            $table->decimal('ai_confidence_score', 5, 2)->nullable();
            $table->enum('status', ['draft', 'reviewed', 'approved', 'rejected', 'delivering', 'delivered', 'failed']);
            $table->boolean('is_duplicate')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
            $table->index('organization');
            $table->index('is_duplicate');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('processed_notifications');
    }
};
