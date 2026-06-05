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
        Schema::create('generated_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('processed_notification_id')->constrained()->cascadeOnDelete();
            $table->enum('image_type', ['recruitment_banner', 'result_banner', 'admit_card_banner', 'answer_key_banner']);
            $table->string('file_path');
            $table->integer('file_size')->default(0);
            $table->json('generation_params')->nullable();
            $table->timestamp('created_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('generated_images');
    }
};
