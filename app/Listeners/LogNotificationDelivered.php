<?php

namespace App\Listeners;

use App\Events\NotificationDelivered;
use App\Models\SystemLog;
use Illuminate\Contracts\Queue\ShouldQueue;

class LogNotificationDelivered implements ShouldQueue
{
    public function handle(NotificationDelivered $event): void
    {
        SystemLog::log('info', 'api', "Notification delivered successfully [{$event->notification->id}]", [
            'processed_notification_id' => $event->notification->id,
            'response_code' => $event->deliveryLog->response_code,
            'endpoint_url' => $event->deliveryLog->endpoint_url,
        ]);
    }
}
