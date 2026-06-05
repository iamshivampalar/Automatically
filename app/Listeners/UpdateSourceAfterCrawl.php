<?php

namespace App\Listeners;

use App\Events\CrawlCompleted;
use App\Models\SystemLog;

class UpdateSourceAfterCrawl
{
    public function handle(CrawlCompleted $event): void
    {
        $event->source->update([
            'last_crawled_at' => now(),
            'retry_count' => 0,
        ]);

        SystemLog::log('info', 'crawl', "Crawl completed for source [{$event->source->id}]", [
            'source_id' => $event->source->id,
            'source_name' => $event->source->name,
            'urls_found' => $event->crawlLog->urls_found,
            'urls_processed' => $event->crawlLog->urls_processed,
        ]);
    }
}
