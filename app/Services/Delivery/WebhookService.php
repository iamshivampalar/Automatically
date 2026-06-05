<?php

namespace App\Services\Delivery;

use App\Models\DeliveryLog;

class WebhookService
{
    public function handleCallback(array $payload): array
    {
        $type = $payload['type'] ?? '';

        return match ($type) {
            'delivery_confirmation' => $this->processDeliveryConfirmation($payload['data'] ?? []),
            'delivery_error' => $this->processDeliveryError($payload['data'] ?? []),
            default => ['status' => 'unknown_type', 'message' => "Unknown webhook type: {$type}"],
        };
    }

    public function verifySignature(array $payload, string $signature): bool
    {
        $secret = config('delivery.webhook_secret', '');

        if (empty($secret)) {
            return false;
        }

        $payloadString = json_encode($payload);
        $expectedSignature = hash_hmac('sha256', $payloadString, $secret);

        return hash_equals($expectedSignature, $signature);
    }

    public function processDeliveryConfirmation(array $data): array
    {
        $deliveryLogId = $data['delivery_log_id'] ?? null;
        $notificationId = $data['notification_id'] ?? null;

        if ($deliveryLogId) {
            $log = DeliveryLog::find($deliveryLogId);
        } elseif ($notificationId) {
            $log = DeliveryLog::where('processed_notification_id', $notificationId)
                ->latest('id')
                ->first();
        } else {
            return ['status' => 'error', 'message' => 'No delivery log identifier provided'];
        }

        if ($log === null) {
            return ['status' => 'error', 'message' => 'Delivery log not found'];
        }

        $log->update([
            'status' => 'delivered',
            'delivered_at' => now(),
            'response_body' => json_encode($data),
        ]);

        $log->processedNotification?->update(['status' => 'delivered']);

        return ['status' => 'success', 'message' => 'Delivery confirmed'];
    }

    public function processDeliveryError(array $data): array
    {
        $deliveryLogId = $data['delivery_log_id'] ?? null;
        $notificationId = $data['notification_id'] ?? null;
        $errorMessage = $data['error'] ?? 'Unknown error';

        if ($deliveryLogId) {
            $log = DeliveryLog::find($deliveryLogId);
        } elseif ($notificationId) {
            $log = DeliveryLog::where('processed_notification_id', $notificationId)
                ->latest('id')
                ->first();
        } else {
            return ['status' => 'error', 'message' => 'No delivery log identifier provided'];
        }

        if ($log === null) {
            return ['status' => 'error', 'message' => 'Delivery log not found'];
        }

        $attempts = $log->attempts ?? 1;

        $log->update([
            'status' => 'failed',
            'response_body' => json_encode(['error' => $errorMessage, 'webhook_data' => $data]),
            'next_retry_at' => now()->addSeconds(pow($attempts, 2) * 60),
        ]);

        return ['status' => 'success', 'message' => 'Error recorded, retry scheduled'];
    }
}
