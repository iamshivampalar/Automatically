<?php

namespace App\Services\AiProcessor\Providers;

use App\Models\AiProvider;

class OpenRouterProvider
{
    protected AiProvider $provider;

    public function __construct(AiProvider $provider)
    {
        $this->provider = $provider;
    }

    public function sendRequest(array $messages): array
    {
        $url = 'https://openrouter.ai/api/v1/chat/completions';

        $payload = [
            'model' => $this->provider->model ?? 'openai/gpt-4',
            'messages' => $messages,
            'max_tokens' => $this->provider->max_tokens ?? 4096,
            'temperature' => $this->provider->temperature ?? 0.1,
        ];

        $headers = $this->buildHeaders();

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_TIMEOUT => 120,
            CURLOPT_CONNECTTIMEOUT => 30,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($response === false) {
            throw new \RuntimeException("OpenRouter API request failed: {$curlError}");
        }

        if ($httpCode >= 400) {
            throw new \RuntimeException("OpenRouter API error (HTTP {$httpCode}): {$response}");
        }

        $decoded = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \RuntimeException('Failed to parse OpenRouter API response');
        }

        return $decoded;
    }

    public function parseResponse(array $response): string
    {
        return $response['choices'][0]['message']['content'] ?? '';
    }

    public function getTokenUsage(array $response): array
    {
        $usage = $response['usage'] ?? [];

        return [
            'prompt_tokens' => $usage['prompt_tokens'] ?? 0,
            'completion_tokens' => $usage['completion_tokens'] ?? 0,
            'total_tokens' => $usage['total_tokens'] ?? 0,
        ];
    }

    private function buildHeaders(): array
    {
        return [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->provider->api_key,
            'HTTP-Referer: ' . config('app.url', 'https://examduniya.com'),
            'X-Title: ExamDuniya Automation Platform',
        ];
    }
}
