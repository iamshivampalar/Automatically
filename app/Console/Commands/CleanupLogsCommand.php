<?php

namespace App\Console\Commands;

use App\Jobs\CleanupLogsJob;
use Illuminate\Console\Command;

class CleanupLogsCommand extends Command
{
    protected $signature = 'logs:cleanup {--days=30 : Retention period in days}';

    protected $description = 'Clean up old log entries beyond retention period';

    public function handle(): int
    {
        $days = (int) $this->option('days');

        CleanupLogsJob::dispatch($days);

        $this->info("Dispatched cleanup job with retention period of {$days} days.");

        return self::SUCCESS;
    }
}
