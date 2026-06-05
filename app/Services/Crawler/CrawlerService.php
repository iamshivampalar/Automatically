<?php

namespace App\Services\Crawler;

use App\Contracts\CrawlerInterface;
use App\Models\CrawlLog;
use App\Models\Source;

class CrawlerService implements CrawlerInterface
{
    /**
     * @var array<CrawlerInterface>
     */
    protected array $crawlers;

    public function __construct(array $crawlers = [])
    {
        $this->crawlers = $crawlers;
    }

    public function crawl(Source $source): CrawlLog
    {
        $crawlLog = CrawlLog::create([
            'source_id' => $source->id,
            'status' => 'running',
            'urls_found' => 0,
            'urls_processed' => 0,
            'errors_count' => 0,
            'started_at' => now(),
        ]);

        try {
            $crawler = $this->getCrawlerForType($source->type);

            if ($crawler === null) {
                throw new \RuntimeException("No crawler available for source type: {$source->type}");
            }

            $crawler->crawl($source, $crawlLog);

            $crawlLog->update([
                'status' => 'success',
                'completed_at' => now(),
            ]);

            $source->update([
                'last_crawled_at' => now(),
                'retry_count' => 0,
            ]);
        } catch (\Throwable $e) {
            $crawlLog->update([
                'status' => 'failed',
                'errors_count' => $crawlLog->errors_count + 1,
                'error_details' => array_merge(
                    $crawlLog->error_details ?? [],
                    [['message' => $e->getMessage(), 'time' => now()->toIso8601String()]]
                ),
                'completed_at' => now(),
            ]);

            $source->update([
                'retry_count' => ($source->retry_count ?? 0) + 1,
            ]);
        }

        return $crawlLog;
    }

    public function supports(string $sourceType): bool
    {
        foreach ($this->crawlers as $crawler) {
            if ($crawler->supports($sourceType)) {
                return true;
            }
        }

        return false;
    }

    private function getCrawlerForType(string $type): ?object
    {
        foreach ($this->crawlers as $crawler) {
            if ($crawler->supports($type)) {
                return $crawler;
            }
        }

        return null;
    }
}
