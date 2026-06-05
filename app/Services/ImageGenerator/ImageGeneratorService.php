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
        $this->drawText($image, 5, 50, 30, strtoupper($orgName), $white, 16);

        // Recruitment name
        $recruitmentName = $notification->recruitment_name ?? 'Recruitment Notification';
        $this->drawText($image, 5, 50, 120, $recruitmentName, $yellow, 16);

        // Vacancy count
        if (! empty($notification->vacancy_count)) {
            $vacancyText = "Total Vacancies: {$notification->vacancy_count}";
            $this->drawText($image, 5, 50, 200, $vacancyText, $white, 16);
        }

        // Important dates
        $dates = $notification->important_dates;
        if (is_array($dates)) {
            $yPos = 280;
            $this->drawText($image, 4, 50, $yPos, 'Important Dates:', $yellow, 14);
            $yPos += 30;

            if (! empty($dates['last_date'])) {
                $this->drawText($image, 4, 50, $yPos, "Last Date: {$dates['last_date']}", $white, 14);
                $yPos += 25;
            }
            if (! empty($dates['exam_date'])) {
                $this->drawText($image, 4, 50, $yPos, "Exam Date: {$dates['exam_date']}", $white, 14);
            }
        }

        // Footer
        imagefilledrectangle($image, 0, 580, 1200, 630, $lightBlue);
        $this->drawText($image, 3, 50, 595, 'ExamDuniya.com - Your Career Guide', $white, 12);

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
        $this->drawText($image, 5, 50, 30, 'RESULT DECLARED', $bgColor, 16);

        // Organization
        $orgName = $notification->organization ?? 'Organization';
        $this->drawText($image, 5, 50, 120, strtoupper($orgName), $gold, 16);

        // Recruitment name
        $name = $notification->recruitment_name ?? 'Exam Result';
        $this->drawText($image, 5, 50, 180, $name, $white, 16);

        // Footer
        imagefilledrectangle($image, 0, 580, 1200, 630, $lightGreen);
        $this->drawText($image, 3, 50, 595, 'ExamDuniya.com - Check Your Result Now', $bgColor, 12);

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
        $this->drawText($image, 5, 50, 30, 'ADMIT CARD RELEASED', $white, 16);

        // Organization
        $orgName = $notification->organization ?? 'Organization';
        $this->drawText($image, 5, 50, 120, strtoupper($orgName), $gold, 16);

        // Recruitment name
        $name = $notification->recruitment_name ?? 'Admit Card';
        $this->drawText($image, 5, 50, 180, $name, $white, 16);

        // Exam date
        $dates = $notification->important_dates;
        if (is_array($dates) && ! empty($dates['exam_date'])) {
            $this->drawText($image, 5, 50, 280, "Exam Date: {$dates['exam_date']}", $gold, 16);
        }

        // Footer
        imagefilledrectangle($image, 0, 580, 1200, 630, $coral);
        $this->drawText($image, 3, 50, 595, 'ExamDuniya.com - Download Your Admit Card', $white, 12);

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
        $this->drawText($image, 5, 50, 30, 'ANSWER KEY RELEASED', $bgColor, 16);

        // Organization
        $orgName = $notification->organization ?? 'Organization';
        $this->drawText($image, 5, 50, 120, strtoupper($orgName), $gold, 16);

        // Recruitment name
        $name = $notification->recruitment_name ?? 'Answer Key';
        $this->drawText($image, 5, 50, 180, $name, $white, 16);

        // Objection dates
        $dates = $notification->important_dates;
        if (is_array($dates) && ! empty($dates['last_date'])) {
            $this->drawText($image, 5, 50, 280, "Last Date for Objection: {$dates['last_date']}", $gold, 16);
        }

        // Footer
        imagefilledrectangle($image, 0, 580, 1200, 630, $lavender);
        $this->drawText($image, 3, 50, 595, 'ExamDuniya.com - Check Answer Key & Raise Objections', $bgColor, 12);

        return $image;
    }

    private function drawText(\GdImage $image, int $font, int $x, int $y, string $text, int $color, float $ttfSize = 14): void
    {
        $fontPath = $this->findTtfFont();

        if ($fontPath !== null) {
            // Use imagettftext for Unicode/Devanagari support
            // TTF y-coordinate is baseline, not top-left; adjust accordingly
            $adjustedY = $y + (int) ($ttfSize * 1.2);
            imagettftext($image, $ttfSize, 0, $x, $adjustedY, $color, $fontPath, $text);
        } else {
            // Fallback to imagestring (ASCII only, limited font sizes 1-5)
            imagestring($image, $font, $x, $y, $text, $color);
        }
    }

    private function findTtfFont(): ?string
    {
        // Check common font paths for TTF fonts that support Devanagari/Unicode
        $fontPaths = [
            storage_path('app/fonts/NotoSans-Regular.ttf'),
            storage_path('app/fonts/DejaVuSans.ttf'),
            '/usr/share/fonts/truetype/noto/NotoSans-Regular.ttf',
            '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf',
            '/usr/share/fonts/TTF/DejaVuSans.ttf',
            '/usr/share/fonts/noto/NotoSans-Regular.ttf',
        ];

        foreach ($fontPaths as $path) {
            if (file_exists($path)) {
                return $path;
            }
        }

        return null;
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
