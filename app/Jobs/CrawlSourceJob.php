<?php

namespace App\Jobs;

use App\Events\CrawlCompleted;
use App\Models\Source;
use App\Models\SystemLog;
use App\Services\Crawler\CrawlerService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CrawlSourceJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public Source $source;

    public $tries = 3;

    public $backoff = [60, 300, 900];

    public $queue = 'crawling';

    public function __construct(Source $source)
    {
        $this->source = $source;
    }

    public function handle(): void
    {
        $crawlerService = app(CrawlerService::class);

        $crawlLog = $crawlerService->crawl($this->source);

        event(new CrawlCompleted($this->source, $crawlLog));
    }

    public function failed(\Throwable $exception): void
    {
        SystemLog::log('error', 'crawl', "Crawl failed for source [{$this->source->id}]: {$exception->getMessage()}", [
            'source_id' => $this->source->id,
            'source_name' => $this->source->name,
            'exception' => $exception->getMessage(),
        ]);
    }
}
