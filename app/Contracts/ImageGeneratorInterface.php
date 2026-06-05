<?php

namespace App\Contracts;

use App\Models\ProcessedNotification;
use App\Models\GeneratedImage;

interface ImageGeneratorInterface
{
    public function generate(ProcessedNotification $notification, string $type): GeneratedImage;

    public function supports(string $imageType): bool;
}
