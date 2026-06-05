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
        Schema::create('raw_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('source_id')->constrained()->cascadeOnDelete();
            $table->foreignId('crawl_log_id')->constrained()->cascadeOnDelete();
            $table->text('url');
            $table->string('url_hash', 64)->unique();
            $table->longText('raw_content');
            $table->string('content_type')->default('text/html');
            $table->string('file_path')->nullable();
            $table->enum('status', ['pending', 'processing', 'processed', 'failed']);
            $table->timestamps();

            $table->index('source_id');
            $table->index('status');
            $table->index('url_hash');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('raw_notifications');
    }
};
