<?php

namespace App\Jobs;

use App\Events\NotificationProcessed;
use App\Models\RawNotification;
use App\Models\SystemLog;
use App\Services\AiProcessor\AiProcessorService;
use App\Services\DuplicateDetector\DuplicateDetectorService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public RawNotification $notification;

    public $tries = 2;

    public $backoff = [120, 600];

    public $queue = 'processing';

    public function __construct(RawNotification $notification)
    {
        $this->notification = $notification;
    }

    public function handle(): void
    {
        $aiProcessor = app(AiProcessorService::class);
        $duplicateDetector = app(DuplicateDetectorService::class);

        $processedNotification = $aiProcessor->process($this->notification);

        if ($duplicateDetector->isDuplicate($processedNotification)) {
            $processedNotification->update(['is_duplicate' => true]);
        }

        event(new NotificationProcessed($processedNotification));
    }

    public function failed(\Throwable $exception): void
    {
        $this->notification->update(['status' => 'failed']);

        SystemLog::log('error', 'ai', "Processing failed for notification [{$this->notification->id}]: {$exception->getMessage()}", [
            'raw_notification_id' => $this->notification->id,
            'exception' => $exception->getMessage(),
        ]);
    }
}
