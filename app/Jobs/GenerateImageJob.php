<?php

namespace App\Jobs;

use App\Models\ProcessedNotification;
use App\Models\SystemLog;
use App\Services\ImageGenerator\ImageGeneratorService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateImageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public ProcessedNotification $notification;

    public string $imageType;

    public $tries = 2;

    public $queue = 'images';

    public function __construct(ProcessedNotification $notification, string $imageType)
    {
        $this->notification = $notification;
        $this->imageType = $imageType;
    }

    public function handle(): void
    {
        $imageGenerator = app(ImageGeneratorService::class);

        $imageGenerator->generate($this->notification, $this->imageType);
    }

    public function failed(\Throwable $exception): void
    {
        SystemLog::log('error', 'image', "Image generation failed for notification [{$this->notification->id}]: {$exception->getMessage()}", [
            'processed_notification_id' => $this->notification->id,
            'image_type' => $this->imageType,
            'exception' => $exception->getMessage(),
        ]);
    }
}
