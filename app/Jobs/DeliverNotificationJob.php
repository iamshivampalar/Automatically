<?php

namespace App\Jobs;

use App\Events\NotificationDelivered;
use App\Models\ProcessedNotification;
use App\Models\SystemLog;
use App\Services\Delivery\DeliveryService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class DeliverNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public ProcessedNotification $notification;

    public $tries = 5;

    public $backoff = [60, 300, 900, 3600, 7200];

    public $queue = 'delivery';

    public function __construct(ProcessedNotification $notification)
    {
        $this->notification = $notification;
    }

    public function handle(): void
    {
        $deliveryService = app(DeliveryService::class);

        $deliveryLog = $deliveryService->deliver($this->notification);

        if ($deliveryLog->status === 'delivered') {
            $this->notification->update(['status' => 'delivered']);
            event(new NotificationDelivered($this->notification, $deliveryLog));
        }
    }

    public function failed(\Throwable $exception): void
    {
        $this->notification->update(['status' => 'failed']);

        SystemLog::log('error', 'delivery', "Delivery failed for notification [{$this->notification->id}]: {$exception->getMessage()}", [
            'processed_notification_id' => $this->notification->id,
            'exception' => $exception->getMessage(),
        ]);
    }
}
