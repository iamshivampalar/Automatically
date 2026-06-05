<?php

namespace App\Console\Commands;

use App\Jobs\GenerateImageJob;
use App\Models\ProcessedNotification;
use Illuminate\Console\Command;

class GenerateImagesCommand extends Command
{
    protected $signature = 'images:generate {--type=recruitment_banner : Image type to generate}';

    protected $description = 'Generate images for approved notifications without banners';

    public function handle(): int
    {
        $type = $this->option('type');

        $notifications = ProcessedNotification::approved()
            ->whereDoesntHave('generatedImages', function ($query) use ($type) {
                $query->where('image_type', $type);
            })
            ->get();

        $count = $notifications->count();

        foreach ($notifications as $notification) {
            GenerateImageJob::dispatch($notification, $type);
        }

        $this->info("Dispatched {$count} image generation job(s) for type [{$type}].");

        return self::SUCCESS;
    }
}
