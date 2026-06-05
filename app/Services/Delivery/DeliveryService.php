<?php

namespace App\Services\Delivery;

use App\Contracts\DeliveryInterface;
use App\Models\DeliveryLog;
use App\Models\ProcessedNotification;

class DeliveryService implements DeliveryInterface
{
    protected string $endpointUrl;

    protected string $authToken;

    protected int $timeout;

    public function __construct()
    {
        $this->endpointUrl = config('delivery.endpoint_url', '');
        $this->authToken = config('delivery.auth_token', '');
        $this->timeout = (int) config('delivery.timeout', 30);
    }

    public function deliver(ProcessedNotification $notification): DeliveryLog
    {
        $payload = $this->buildPayload($notification);

        $deliveryLog = DeliveryLog::create([
            'processed_notification_id' => $notification->id,
            'endpoint_url' => $this->endpointUrl,
            'method' => 'POST',
            'request_payload' => $payload,
            'status' => 'pending',
            'attempts' => 1,
        ]);

        try {
            $response = $this->sendRequest($this->endpointUrl, 'POST', $payload);

            $httpCode = $response['http_code'] ?? 0;
            $responseBody = $response['body'] ?? '';

            if ($httpCode >= 200 && $httpCode < 300) {
                $deliveryLog->update([
                    'response_code' => $httpCode,
                    'response_body' => $responseBody,
                    'status' => 'delivered',
                    'delivered_at' => now(),
                ]);

                $notification->update(['status' => 'delivered']);
            } elseif ($httpCode >= 400 && $httpCode < 500) {
                // Client error - do not retry
                $deliveryLog->update([
                    'response_code' => $httpCode,
                    'response_body' => $responseBody,
                    'status' => 'failed',
                ]);
            } else {
                // Server error - schedule retry
                $deliveryLog->update([
                    'response_code' => $httpCode,
                    'response_body' => $responseBody,
                    'status' => 'failed',
                    'next_retry_at' => now()->addSeconds(pow($deliveryLog->attempts, 2) * 60),
                ]);
            }
        } catch (\Throwable $e) {
            $deliveryLog->update([
                'response_body' => $e->getMessage(),
                'status' => 'failed',
                'next_retry_at' => now()->addSeconds(pow($deliveryLog->attempts, 2) * 60),
            ]);
        }

        return $deliveryLog;
    }

    public function retry(DeliveryLog $log): DeliveryLog
    {
        $maxRetries = (int) config('delivery.max_retries', 5);
        $attempts = $log->attempts + 1;

        // Check if max retries exceeded
        if ($attempts > $maxRetries) {
            $log->update([
                'status' => 'failed',
                'attempts' => $attempts,
                'next_retry_at' => null,
            ]);

            $log->processedNotification?->update(['status' => 'failed']);

            return $log;
        }

        try {
            $response = $this->sendRequest(
                $log->endpoint_url,
                $log->method ?? 'POST',
                $log->request_payload ?? []
            );

            $httpCode = $response['http_code'] ?? 0;
            $responseBody = $response['body'] ?? '';

            if ($httpCode >= 200 && $httpCode < 300) {
                $log->update([
                    'response_code' => $httpCode,
                    'response_body' => $responseBody,
                    'status' => 'delivered',
                    'attempts' => $attempts,
                    'delivered_at' => now(),
                    'next_retry_at' => null,
                ]);

                $log->processedNotification?->update(['status' => 'delivered']);
            } elseif ($httpCode >= 400 && $httpCode < 500) {
                $log->update([
                    'response_code' => $httpCode,
                    'response_body' => $responseBody,
                    'status' => 'failed',
                    'attempts' => $attempts,
                    'next_retry_at' => null,
                ]);
            } else {
                $log->update([
                    'response_code' => $httpCode,
                    'response_body' => $responseBody,
                    'status' => 'failed',
                    'attempts' => $attempts,
                    'next_retry_at' => now()->addSeconds(pow($attempts, 2) * 60),
                ]);
            }
        } catch (\Throwable $e) {
            $log->update([
                'response_body' => $e->getMessage(),
                'status' => 'failed',
                'attempts' => $attempts,
                'next_retry_at' => now()->addSeconds(pow($attempts, 2) * 60),
            ]);
        }

        return $log;
    }

    public function isEndpointHealthy(): bool
    {
        try {
            $response = $this->sendRequest($this->endpointUrl, 'GET', []);

            $httpCode = $response['http_code'] ?? 0;

            return $httpCode >= 200 && $httpCode < 400;
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function sendRequest(string $url, string $method, array $payload): array
    {
        $ch = curl_init($url);

        $headers = [
            'Content-Type: application/json',
            'Accept: application/json',
            'Authorization: Bearer ' . $this->authToken,
        ];

        $options = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_CONNECTTIMEOUT => 10,
        ];

        if ($method === 'POST') {
            $options[CURLOPT_POST] = true;
            $options[CURLOPT_POSTFIELDS] = json_encode($payload);
        } elseif ($method === 'PUT') {
            $options[CURLOPT_CUSTOMREQUEST] = 'PUT';
            $options[CURLOPT_POSTFIELDS] = json_encode($payload);
        }

        curl_setopt_array($ch, $options);

        $body = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($body === false) {
            throw new \RuntimeException("Delivery request failed: {$curlError}");
        }

        return [
            'http_code' => $httpCode,
            'body' => $body,
        ];
    }

    private function buildPayload(ProcessedNotification $notification): array
    {
        return [
            'notification_id' => $notification->id,
            'recruitment_name' => $notification->recruitment_name,
            'organization' => $notification->organization,
            'advertisement_number' => $notification->advertisement_number,
            'vacancy_count' => $notification->vacancy_count,
            'qualification' => $notification->qualification,
            'age_limit' => $notification->age_limit,
            'salary' => $notification->salary,
            'application_fee' => $notification->application_fee,
            'important_dates' => $notification->important_dates,
            'selection_process' => $notification->selection_process,
            'official_website' => $notification->official_website,
            'apply_online_link' => $notification->apply_online_link,
            'notification_pdf_link' => $notification->notification_pdf_link,
            'ai_provider_used' => $notification->ai_provider_used,
            'ai_model_used' => $notification->ai_model_used,
            'ai_confidence_score' => $notification->ai_confidence_score,
            'source_url' => $notification->rawNotification?->url,
            'processed_at' => $notification->created_at?->toIso8601String(),
        ];
    }
}
