<?php

namespace App\Events;

use App\Models\DeliveryLog;
use App\Models\ProcessedNotification;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NotificationDelivered
{
    use Dispatchable, SerializesModels;

    public ProcessedNotification $notification;

    public DeliveryLog $deliveryLog;

    public function __construct(ProcessedNotification $notification, DeliveryLog $deliveryLog)
    {
        $this->notification = $notification;
        $this->deliveryLog = $deliveryLog;
    }
}
