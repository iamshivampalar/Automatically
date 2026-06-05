<?php

namespace App\Services\AiProcessor\Providers;

use App\Models\AiProvider;

class ClaudeProvider
{
    protected AiProvider $provider;

    public function __construct(AiProvider $provider)
    {
        $this->provider = $provider;
    }

    public function sendRequest(array $messages): array
    {
        $url = 'https://api.anthropic.com/v1/messages';

        $systemMessage = '';
        $conversationMessages = [];

        foreach ($messages as $message) {
            if ($message['role'] === 'system') {
                $systemMessage = $message['content'];
            } else {
                $conversationMessages[] = [
                    'role' => $message['role'],
                    'content' => $message['content'],
                ];
            }
        }

        $payload = [
            'model' => $this->provider->model ?? 'claude-3-sonnet-20240229',
            'max_tokens' => $this->provider->max_tokens ?? 4096,
            'messages' => $conversationMessages,
        ];

        if (! empty($systemMessage)) {
            $payload['system'] = $systemMessage;
        }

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
            throw new \RuntimeException("Claude API request failed: {$curlError}");
        }

        if ($httpCode >= 400) {
            throw new \RuntimeException("Claude API error (HTTP {$httpCode}): {$response}");
        }

        $decoded = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \RuntimeException('Failed to parse Claude API response');
        }

        return $decoded;
    }

    public function parseResponse(array $response): string
    {
        $content = $response['content'] ?? [];

        foreach ($content as $block) {
            if (($block['type'] ?? '') === 'text') {
                return $block['text'] ?? '';
            }
        }

        return '';
    }

    public function getTokenUsage(array $response): array
    {
        $usage = $response['usage'] ?? [];

        return [
            'prompt_tokens' => $usage['input_tokens'] ?? 0,
            'completion_tokens' => $usage['output_tokens'] ?? 0,
            'total_tokens' => ($usage['input_tokens'] ?? 0) + ($usage['output_tokens'] ?? 0),
        ];
    }

    private function buildHeaders(): array
    {
        return [
            'Content-Type: application/json',
            'x-api-key: ' . $this->provider->api_key,
            'anthropic-version: 2023-06-01',
        ];
    }
}
