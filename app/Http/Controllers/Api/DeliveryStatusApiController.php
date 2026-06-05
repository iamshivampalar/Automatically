<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DeliveryLogResource;
use App\Models\DeliveryLog;
use Illuminate\Http\Request;

class DeliveryStatusApiController extends Controller
{
    public function index()
    {
        $stats = [
            'total' => DeliveryLog::count(),
            'delivered' => DeliveryLog::delivered()->count(),
            'failed' => DeliveryLog::failed()->count(),
            'pending' => DeliveryLog::pending()->count(),
        ];

        return response()->json(['data' => $stats]);
    }

    public function show(int $id)
    {
        $delivery = DeliveryLog::findOrFail($id);

        return new DeliveryLogResource($delivery);
    }

    public function pending()
    {
        $deliveries = DeliveryLog::pending()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return DeliveryLogResource::collection($deliveries);
    }

    public function webhook(Request $request)
    {
        // Verify webhook signature
        $signature = $request->header('X-Webhook-Signature', '');
        $payload = $request->all();
        $webhookService = new \App\Services\Delivery\WebhookService();

        if (! $webhookService->verifySignature($payload, $signature)) {
            return response()->json(['error' => 'Invalid webhook signature.'], 403);
        }

        $validated = $request->validate([
            'delivery_id' => 'required|integer|exists:delivery_logs,id',
            'status' => 'required|in:delivered,failed',
            'response_code' => 'nullable|integer',
            'response_body' => 'nullable|string',
        ]);

        $delivery = DeliveryLog::findOrFail($validated['delivery_id']);
        $delivery->update([
            'status' => $validated['status'],
            'response_code' => $validated['response_code'] ?? null,
            'response_body' => $validated['response_body'] ?? null,
            'delivered_at' => $validated['status'] === 'delivered' ? now() : null,
        ]);

        return response()->json(['message' => 'Delivery status updated.']);
    }
}
