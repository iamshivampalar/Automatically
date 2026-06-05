<?php

namespace App\Events;

use App\Models\ProcessedNotification;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NotificationProcessed
{
    use Dispatchable, SerializesModels;

    public ProcessedNotification $notification;

    public function __construct(ProcessedNotification $notification)
    {
        $this->notification = $notification;
    }
}
