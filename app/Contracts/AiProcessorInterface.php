<?php

namespace App\Contracts;

use App\Models\RawNotification;
use App\Models\ProcessedNotification;

interface AiProcessorInterface
{
    public function process(RawNotification $notification): ProcessedNotification;

    public function getAvailableProvider(): ?\App\Models\AiProvider;
}
