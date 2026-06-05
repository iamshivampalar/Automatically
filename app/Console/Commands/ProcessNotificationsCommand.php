<?php

namespace App\Console\Commands;

use App\Jobs\ProcessNotificationJob;
use App\Models\RawNotification;
use Illuminate\Console\Command;

class ProcessNotificationsCommand extends Command
{
    protected $signature = 'notifications:process {--limit=50 : Maximum notifications to process}';

    protected $description = 'Dispatch AI processing jobs for pending raw notifications';

    public function handle(): int
    {
        $limit = (int) $this->option('limit');

        $notifications = RawNotification::pending()->limit($limit)->get();

        $count = $notifications->count();

        foreach ($notifications as $notification) {
            ProcessNotificationJob::dispatch($notification);
        }

        $this->info("Dispatched {$count} processing job(s).");

        return self::SUCCESS;
    }
}
