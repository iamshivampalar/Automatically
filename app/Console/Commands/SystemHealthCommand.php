<?php

namespace App\Console\Commands;

use App\Models\AiProvider;
use App\Models\SystemLog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SystemHealthCommand extends Command
{
    protected $signature = 'system:health';

    protected $description = 'Check system health: database, queue, storage, providers';

    public function handle(): int
    {
        $results = [];

        // Check database connectivity
        try {
            DB::connection()->getPdo();
            $results[] = ['Database', 'Connected', 'OK'];
        } catch (\Throwable $e) {
            $results[] = ['Database', 'Disconnected', 'FAIL'];
        }

        // Check pending jobs in queue
        try {
            $pendingJobs = DB::table('jobs')->count();
            $status = $pendingJobs > 1000 ? 'WARNING' : 'OK';
            $results[] = ['Queue', "{$pendingJobs} pending jobs", $status];
        } catch (\Throwable $e) {
            $results[] = ['Queue', 'Unable to check', 'FAIL'];
        }

        // Check storage space
        $freeSpace = disk_free_space(storage_path());
        $freeSpaceMb = $freeSpace !== false ? round($freeSpace / 1024 / 1024) : 0;
        $storageStatus = $freeSpaceMb < 500 ? 'WARNING' : 'OK';
        $results[] = ['Storage', "{$freeSpaceMb} MB free", $storageStatus];

        // Check active AI providers
        try {
            $activeProviders = AiProvider::where('is_active', true)->count();
            $providerStatus = $activeProviders === 0 ? 'WARNING' : 'OK';
            $results[] = ['AI Providers', "{$activeProviders} active", $providerStatus];
        } catch (\Throwable $e) {
            $results[] = ['AI Providers', 'Unable to check', 'FAIL'];
        }

        $this->table(['Component', 'Details', 'Status'], $results);

        // Log health check
        $hasFailures = collect($results)->contains(fn ($r) => $r[2] === 'FAIL');

        SystemLog::log(
            $hasFailures ? 'warning' : 'info',
            'system',
            'System health check completed',
            ['results' => $results]
        );

        return $hasFailures ? self::FAILURE : self::SUCCESS;
    }
}
