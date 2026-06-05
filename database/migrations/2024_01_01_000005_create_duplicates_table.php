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
        Schema::create('duplicates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('processed_notification_id')->constrained()->cascadeOnDelete();
            $table->foreignId('original_notification_id')->constrained('processed_notifications')->cascadeOnDelete();
            $table->enum('detection_level', ['url_hash', 'notification_number', 'name_organization', 'content_similarity']);
            $table->decimal('similarity_score', 5, 2)->nullable();
            $table->timestamp('created_at')->nullable();

            $table->index('detection_level');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('duplicates');
    }
};
