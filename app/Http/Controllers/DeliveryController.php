<?php

namespace App\Http\Controllers;

use App\Models\DeliveryLog;
use Illuminate\Http\Request;

class DeliveryController extends Controller
{
    public function index(Request $request)
    {
        $query = DeliveryLog::with('processedNotification');

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $logs = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('delivery.index', compact('logs'));
    }

    public function show(DeliveryLog $log)
    {
        $log->load('processedNotification');

        return view('delivery.show', compact('log'));
    }

    public function retry(DeliveryLog $log)
    {
        $log->update([
            'status' => 'pending',
            'attempts' => 0,
            'next_retry_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Delivery retry queued.');
    }
}
