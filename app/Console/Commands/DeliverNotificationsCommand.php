<?php

namespace App\Console\Commands;

use App\Jobs\DeliverNotificationJob;
use App\Models\ProcessedNotification;
use Illuminate\Console\Command;

class DeliverNotificationsCommand extends Command
{
    protected $signature = 'notifications:deliver {--limit=20 : Maximum to deliver}';

    protected $description = 'Dispatch delivery jobs for approved notifications ready to send';

    public function handle(): int
    {
        $limit = (int) $this->option('limit');

        $notifications = ProcessedNotification::readyForDelivery()->limit($limit)->get();

        $count = $notifications->count();

        foreach ($notifications as $notification) {
            $notification->update(['status' => 'delivering']);
            DeliverNotificationJob::dispatch($notification);
        }

        $this->info("Dispatched {$count} delivery job(s).");

        return self::SUCCESS;
    }
}
