<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AiUsageLog;
use Illuminate\Support\Facades\DB;

class AiUsageApiController extends Controller
{
    public function index()
    {
        $stats = [
            'total_tokens' => AiUsageLog::sum('total_tokens'),
            'total_cost' => AiUsageLog::sum('cost_estimate'),
            'total_requests' => AiUsageLog::count(),
            'by_provider' => AiUsageLog::select('ai_provider_id')
                ->selectRaw('SUM(total_tokens) as tokens')
                ->selectRaw('SUM(cost_estimate) as cost')
                ->selectRaw('COUNT(*) as requests')
                ->groupBy('ai_provider_id')
                ->with('aiProvider:id,name,provider')
                ->get(),
        ];

        return response()->json(['data' => $stats]);
    }

    public function daily()
    {
        $usage = AiUsageLog::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(total_tokens) as tokens'),
            DB::raw('SUM(cost_estimate) as cost'),
            DB::raw('COUNT(*) as requests')
        )
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date', 'desc')
            ->get();

        return response()->json(['data' => $usage]);
    }
}
