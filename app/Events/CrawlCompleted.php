<?php

namespace App\Events;

use App\Models\CrawlLog;
use App\Models\Source;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CrawlCompleted
{
    use Dispatchable, SerializesModels;

    public Source $source;

    public CrawlLog $crawlLog;

    public function __construct(Source $source, CrawlLog $crawlLog)
    {
        $this->source = $source;
        $this->crawlLog = $crawlLog;
    }
}
