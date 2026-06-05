<?php

namespace App\Http\Controllers;

use App\Models\AiUsageLog;
use App\Models\CrawlLog;
use App\Models\DeliveryLog;
use App\Models\ProcessedNotification;
use App\Models\Source;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_sources' => Source::count(),
            'active_sources' => Source::active()->count(),
            'todays_crawls' => CrawlLog::whereDate('created_at', today())->count(),
            'new_notifications' => ProcessedNotification::whereDate('created_at', today())->count(),
            'sent_notifications' => ProcessedNotification::delivered()->count(),
            'failed_jobs' => DB::table('failed_jobs')->count(),
            'queue_pending' => DB::table('jobs')->count(),
            'ai_usage_today' => AiUsageLog::whereDate('created_at', today())->sum('total_tokens'),
            'delivery_pending' => DeliveryLog::pending()->count(),
        ];

        return view('dashboard.index', compact('stats'));
    }
}
