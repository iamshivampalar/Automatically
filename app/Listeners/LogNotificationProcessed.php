<?php

namespace App\Listeners;

use App\Events\NotificationProcessed;
use App\Models\SystemLog;
use Illuminate\Contracts\Queue\ShouldQueue;

class LogNotificationProcessed implements ShouldQueue
{
    public function handle(NotificationProcessed $event): void
    {
        SystemLog::log('info', 'ai', "Notification processed successfully [{$event->notification->id}]", [
            'processed_notification_id' => $event->notification->id,
            'ai_provider_used' => $event->notification->ai_provider_used,
            'ai_model_used' => $event->notification->ai_model_used,
            'confidence_score' => $event->notification->ai_confidence_score,
        ]);
    }
}
