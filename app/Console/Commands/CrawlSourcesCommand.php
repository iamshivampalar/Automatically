<?php

namespace App\Console\Commands;

use App\Jobs\CrawlSourceJob;
use App\Models\Source;
use Illuminate\Console\Command;

class CrawlSourcesCommand extends Command
{
    protected $signature = 'crawl:sources {--source= : Crawl specific source ID} {--force : Ignore frequency check}';

    protected $description = 'Dispatch crawl jobs for active sources due for crawling';

    public function handle(): int
    {
        $sourceId = $this->option('source');
        $force = $this->option('force');

        if ($sourceId) {
            $source = Source::find($sourceId);

            if (! $source) {
                $this->error("Source with ID [{$sourceId}] not found.");

                return self::FAILURE;
            }

            CrawlSourceJob::dispatch($source);
            $this->info("Dispatched crawl job for source [{$source->name}].");

            return self::SUCCESS;
        }

        if ($force) {
            $sources = Source::active()->get();
        } else {
            $sources = Source::dueForCrawl()->get();
        }

        $count = $sources->count();

        foreach ($sources as $source) {
            CrawlSourceJob::dispatch($source);
        }

        $this->info("Dispatched {$count} crawl job(s).");

        return self::SUCCESS;
    }
}
