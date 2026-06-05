<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\NotificationResource;
use App\Models\ProcessedNotification;
use Illuminate\Http\Request;

class NotificationApiController extends Controller
{
    public function index(Request $request)
    {
        $notifications = ProcessedNotification::where(function ($query) {
            $query->where('status', 'approved')
                ->orWhere('status', 'delivered');
        })
            ->orderBy('created_at', 'desc')
            ->paginate($request->input('per_page', 15));

        return NotificationResource::collection($notifications);
    }

    public function show(int $id)
    {
        $notification = ProcessedNotification::findOrFail($id);

        return new NotificationResource($notification);
    }

    public function latest(Request $request)
    {
        $limit = min((int) $request->input('limit', 10), 100);

        $notifications = ProcessedNotification::where(function ($query) {
            $query->where('status', 'approved')
                ->orWhere('status', 'delivered');
        })
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();

        return NotificationResource::collection($notifications);
    }
}
