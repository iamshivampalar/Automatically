<?php

namespace App\Jobs;

use App\Models\AiUsageLog;
use App\Models\CrawlLog;
use App\Models\SystemLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CleanupLogsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $retentionDays;

    public $queue = 'maintenance';

    public function __construct(int $retentionDays = 30)
    {
        $this->retentionDays = $retentionDays;
    }

    public function handle(): void
    {
        $systemLogsDeleted = SystemLog::where('created_at', '<', now()->subDays($this->retentionDays))->delete();

        $crawlLogsDeleted = CrawlLog::where('created_at', '<', now()->subDays(60))->delete();

        $aiUsageLogsDeleted = AiUsageLog::where('created_at', '<', now()->subDays(90))->delete();

        SystemLog::log('info', 'maintenance', 'Log cleanup completed', [
            'system_logs_deleted' => $systemLogsDeleted,
            'crawl_logs_deleted' => $crawlLogsDeleted,
            'ai_usage_logs_deleted' => $aiUsageLogsDeleted,
            'retention_days' => $this->retentionDays,
        ]);
    }
}
