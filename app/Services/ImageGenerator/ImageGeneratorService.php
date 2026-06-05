<?php

namespace App\Services\ImageGenerator;

use App\Contracts\ImageGeneratorInterface;
use App\Models\GeneratedImage;
use App\Models\ProcessedNotification;

class ImageGeneratorService implements ImageGeneratorInterface
{
    protected array $allowedTypes = [
        'recruitment_banner',
        'result_banner',
        'admit_card_banner',
        'answer_key_banner',
    ];

    public function generate(ProcessedNotification $notification, string $type): GeneratedImage
    {
        if (! $this->supports($type)) {
            throw new \InvalidArgumentException("Unsupported image type: {$type}");
        }

        $storagePath = storage_path('app/public/images');

        if (! is_dir($storagePath)) {
            mkdir($storagePath, 0755, true);
        }

        $filePath = $this->generateFilePath($notification, $type);
        $fullPath = storage_path('app/public/' . $filePath);

        $image = match ($type) {
            'recruitment_banner' => $this->createRecruitmentBanner($notification),
            'result_banner' => $this->createResultBanner($notification),
            'admit_card_banner' => $this->createAdmitCardBanner($notification),
            'answer_key_banner' => $this->createAnswerKeyBanner($notification),
            default => throw new \InvalidArgumentException("Unsupported image type: {$type}"),
        };

        imagepng($image, $fullPath);
        $fileSize = filesize($fullPath);
        imagedestroy($image);

        $generatedImage = GeneratedImage::create([
            'processed_notification_id' => $notification->id,
            'image_type' => $type,
            'file_path' => $filePath,
            'file_size' => $fileSize,
            'generation_params' => [
                'width' => 1200,
                'height' => 630,
                'format' => 'png',
                'generated_at' => now()->toIso8601String(),
            ],
        ]);

        return $generatedImage;
    }

    public function supports(string $imageType): bool
    {
        return in_array($imageType, $this->allowedTypes, true);
    }

    private function createRecruitmentBanner(ProcessedNotification $notification): \GdImage
    {
        $image = imagecreatetruecolor(1200, 630);

        $bgColor = imagecolorallocate($image, 25, 55, 109);
        $white = imagecolorallocate($image, 255, 255, 255);
        $yellow = imagecolorallocate($image, 255, 204, 0);
        $lightBlue = imagecolorallocate($image, 100, 149, 237);

        imagefill($image, 0, 0, $bgColor);

        // Header bar
        imagefilledrectangle($image, 0, 0, 1200, 80, $lightBlue);

        // Title: Organization
        $orgName = $notification->organization ?? 'Government Organization';
        imagestring($image, 5, 50, 30, strtoupper($orgName), $white);

        // Recruitment name
        $recruitmentName = $notification->recruitment_name ?? 'Recruitment Notification';
        imagestring($image, 5, 50, 120, $recruitmentName, $yellow);

        // Vacancy count
        if (! empty($notification->vacancy_count)) {
            $vacancyText = "Total Vacancies: {$notification->vacancy_count}";
            imagestring($image, 5, 50, 200, $vacancyText, $white);
        }

        // Important dates
        $dates = $notification->important_dates;
        if (is_array($dates)) {
            $yPos = 280;
            imagestring($image, 4, 50, $yPos, 'Important Dates:', $yellow);
            $yPos += 30;

            if (! empty($dates['last_date'])) {
                imagestring($image, 4, 50, $yPos, "Last Date: {$dates['last_date']}", $white);
                $yPos += 25;
            }
            if (! empty($dates['exam_date'])) {
                imagestring($image, 4, 50, $yPos, "Exam Date: {$dates['exam_date']}", $white);
            }
        }

        // Footer
        imagefilledrectangle($image, 0, 580, 1200, 630, $lightBlue);
        imagestring($image, 3, 50, 595, 'ExamDuniya.com - Your Career Guide', $white);

        return $image;
    }

    private function createResultBanner(ProcessedNotification $notification): \GdImage
    {
        $image = imagecreatetruecolor(1200, 630);

        $bgColor = imagecolorallocate($image, 0, 100, 0);
        $white = imagecolorallocate($image, 255, 255, 255);
        $gold = imagecolorallocate($image, 255, 215, 0);
        $lightGreen = imagecolorallocate($image, 144, 238, 144);

        imagefill($image, 0, 0, $bgColor);

        // Header
        imagefilledrectangle($image, 0, 0, 1200, 80, $lightGreen);
        imagestring($image, 5, 50, 30, 'RESULT DECLARED', $bgColor);

        // Organization
        $orgName = $notification->organization ?? 'Organization';
        imagestring($image, 5, 50, 120, strtoupper($orgName), $gold);

        // Recruitment name
        $name = $notification->recruitment_name ?? 'Exam Result';
        imagestring($image, 5, 50, 180, $name, $white);

        // Footer
        imagefilledrectangle($image, 0, 580, 1200, 630, $lightGreen);
        imagestring($image, 3, 50, 595, 'ExamDuniya.com - Check Your Result Now', $bgColor);

        return $image;
    }

    private function createAdmitCardBanner(ProcessedNotification $notification): \GdImage
    {
        $image = imagecreatetruecolor(1200, 630);

        $bgColor = imagecolorallocate($image, 128, 0, 0);
        $white = imagecolorallocate($image, 255, 255, 255);
        $gold = imagecolorallocate($image, 255, 215, 0);
        $coral = imagecolorallocate($image, 255, 127, 80);

        imagefill($image, 0, 0, $bgColor);

        // Header
        imagefilledrectangle($image, 0, 0, 1200, 80, $coral);
        imagestring($image, 5, 50, 30, 'ADMIT CARD RELEASED', $white);

        // Organization
        $orgName = $notification->organization ?? 'Organization';
        imagestring($image, 5, 50, 120, strtoupper($orgName), $gold);

        // Recruitment name
        $name = $notification->recruitment_name ?? 'Admit Card';
        imagestring($image, 5, 50, 180, $name, $white);

        // Exam date
        $dates = $notification->important_dates;
        if (is_array($dates) && ! empty($dates['exam_date'])) {
            imagestring($image, 5, 50, 280, "Exam Date: {$dates['exam_date']}", $gold);
        }

        // Footer
        imagefilledrectangle($image, 0, 580, 1200, 630, $coral);
        imagestring($image, 3, 50, 595, 'ExamDuniya.com - Download Your Admit Card', $white);

        return $image;
    }

    private function createAnswerKeyBanner(ProcessedNotification $notification): \GdImage
    {
        $image = imagecreatetruecolor(1200, 630);

        $bgColor = imagecolorallocate($image, 75, 0, 130);
        $white = imagecolorallocate($image, 255, 255, 255);
        $gold = imagecolorallocate($image, 255, 215, 0);
        $lavender = imagecolorallocate($image, 230, 230, 250);

        imagefill($image, 0, 0, $bgColor);

        // Header
        imagefilledrectangle($image, 0, 0, 1200, 80, $lavender);
        imagestring($image, 5, 50, 30, 'ANSWER KEY RELEASED', $bgColor);

        // Organization
        $orgName = $notification->organization ?? 'Organization';
        imagestring($image, 5, 50, 120, strtoupper($orgName), $gold);

        // Recruitment name
        $name = $notification->recruitment_name ?? 'Answer Key';
        imagestring($image, 5, 50, 180, $name, $white);

        // Objection dates
        $dates = $notification->important_dates;
        if (is_array($dates) && ! empty($dates['last_date'])) {
            imagestring($image, 5, 50, 280, "Last Date for Objection: {$dates['last_date']}", $gold);
        }

        // Footer
        imagefilledrectangle($image, 0, 580, 1200, 630, $lavender);
        imagestring($image, 3, 50, 595, 'ExamDuniya.com - Check Answer Key & Raise Objections', $bgColor);

        return $image;
    }

    private function generateFilePath(ProcessedNotification $notification, string $type): string
    {
        $filename = sprintf(
            'images/%s_%d_%s.png',
            $type,
            $notification->id,
            date('Ymd_His')
        );

        return $filename;
    }
}
