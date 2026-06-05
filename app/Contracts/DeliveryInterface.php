<?php

namespace App\Contracts;

use App\Models\ProcessedNotification;
use App\Models\DeliveryLog;

interface DeliveryInterface
{
    public function deliver(ProcessedNotification $notification): DeliveryLog;

    public function retry(DeliveryLog $log): DeliveryLog;

    public function isEndpointHealthy(): bool;
}
