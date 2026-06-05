<?php

namespace App\Contracts;

use App\Models\Source;
use App\Models\CrawlLog;

interface CrawlerInterface
{
    public function crawl(Source $source): CrawlLog;

    public function supports(string $sourceType): bool;
}
