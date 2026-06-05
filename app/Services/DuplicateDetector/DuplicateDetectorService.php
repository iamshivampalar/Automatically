<?php

namespace App\Services\DuplicateDetector;

use App\Contracts\DuplicateDetectorInterface;
use App\Models\Duplicate;
use App\Models\ProcessedNotification;
use App\Models\RawNotification;

class DuplicateDetectorService implements DuplicateDetectorInterface
{
    protected ?string $detectionLevel = null;

    protected ?float $similarityScore = null;

    protected ?ProcessedNotification $originalNotification = null;

    public function isDuplicate(ProcessedNotification $notification): bool
    {
        $this->detectionLevel = null;
        $this->similarityScore = null;
        $this->originalNotification = null;

        // Level 1: URL hash check
        if ($this->checkUrlHash($notification)) {
            $this->createDuplicateRecord($notification);

            return true;
        }

        // Level 2: Advertisement number check
        if ($this->checkNotificationNumber($notification)) {
            $this->createDuplicateRecord($notification);

            return true;
        }

        // Level 3: Name + Organization combination check
        if ($this->checkNameOrganization($notification)) {
            $this->createDuplicateRecord($notification);

            return true;
        }

        // Level 4: Content similarity check
        if ($this->checkContentSimilarity($notification)) {
            $this->createDuplicateRecord($notification);

            return true;
        }

        return false;
    }

    public function findOriginal(ProcessedNotification $notification): ?ProcessedNotification
    {
        if ($this->originalNotification === null) {
            $this->isDuplicate($notification);
        }

        return $this->originalNotification;
    }

    public function getDetectionLevel(): ?string
    {
        return $this->detectionLevel;
    }

    public function getSimilarityScore(): ?float
    {
        return $this->similarityScore;
    }

    private function checkUrlHash(ProcessedNotification $notification): bool
    {
        $rawNotification = $notification->rawNotification;

        if ($rawNotification === null) {
            return false;
        }

        $urlHash = $rawNotification->url_hash;

        if (empty($urlHash)) {
            return false;
        }

        // Find other raw notifications with the same URL hash
        $duplicateRaw = RawNotification::where('url_hash', $urlHash)
            ->where('id', '!=', $rawNotification->id)
            ->first();

        if ($duplicateRaw === null) {
            return false;
        }

        // Check if that raw notification has a processed notification
        $original = ProcessedNotification::where('raw_notification_id', $duplicateRaw->id)
            ->where('id', '!=', $notification->id)
            ->first();

        if ($original !== null) {
            $this->detectionLevel = 'url_hash';
            $this->similarityScore = 1.0;
            $this->originalNotification = $original;

            return true;
        }

        return false;
    }

    private function checkNotificationNumber(ProcessedNotification $notification): bool
    {
        if (empty($notification->advertisement_number)) {
            return false;
        }

        $original = ProcessedNotification::where('advertisement_number', $notification->advertisement_number)
            ->where('id', '!=', $notification->id)
            ->first();

        if ($original !== null) {
            $this->detectionLevel = 'advertisement_number';
            $this->similarityScore = 1.0;
            $this->originalNotification = $original;

            return true;
        }

        return false;
    }

    private function checkNameOrganization(ProcessedNotification $notification): bool
    {
        if (empty($notification->recruitment_name) || empty($notification->organization)) {
            return false;
        }

        $original = ProcessedNotification::where('recruitment_name', $notification->recruitment_name)
            ->where('organization', $notification->organization)
            ->where('id', '!=', $notification->id)
            ->first();

        if ($original !== null) {
            $this->detectionLevel = 'name_organization';
            $this->similarityScore = 1.0;
            $this->originalNotification = $original;

            return true;
        }

        return false;
    }

    private function checkContentSimilarity(ProcessedNotification $notification): bool
    {
        $threshold = 85.0;

        $candidates = ProcessedNotification::where('id', '!=', $notification->id)
            ->where('organization', $notification->organization)
            ->limit(50)
            ->get();

        $notificationText = $this->buildComparisonText($notification);

        foreach ($candidates as $candidate) {
            $candidateText = $this->buildComparisonText($candidate);

            $similarity = 0.0;
            similar_text($notificationText, $candidateText, $similarity);

            if ($similarity >= $threshold) {
                $this->detectionLevel = 'content_similarity';
                $this->similarityScore = round($similarity / 100, 4);
                $this->originalNotification = $candidate;

                return true;
            }
        }

        return false;
    }

    private function buildComparisonText(ProcessedNotification $notification): string
    {
        return implode(' | ', array_filter([
            $notification->recruitment_name,
            $notification->organization,
            $notification->advertisement_number,
            $notification->qualification,
            $notification->vacancy_count,
        ]));
    }

    private function createDuplicateRecord(ProcessedNotification $notification): void
    {
        if ($this->originalNotification === null) {
            return;
        }

        Duplicate::create([
            'processed_notification_id' => $notification->id,
            'original_notification_id' => $this->originalNotification->id,
            'detection_level' => $this->detectionLevel,
            'similarity_score' => $this->similarityScore,
        ]);

        $notification->update(['is_duplicate' => true]);
    }
}
