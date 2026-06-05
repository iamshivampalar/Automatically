<?php

namespace App\Contracts;

use App\Models\ProcessedNotification;

interface DuplicateDetectorInterface
{
    public function isDuplicate(ProcessedNotification $notification): bool;

    public function findOriginal(ProcessedNotification $notification): ?ProcessedNotification;

    public function getDetectionLevel(): ?string;

    public function getSimilarityScore(): ?float;
}
