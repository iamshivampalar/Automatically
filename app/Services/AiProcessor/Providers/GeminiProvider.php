<?php

namespace App\Services\AiProcessor\Providers;

use App\Models\AiProvider;

class GeminiProvider
{
    protected AiProvider $provider;

    public function __construct(AiProvider $provider)
    {
        $this->provider = $provider;
    }

    public function sendRequest(array $messages): array
    {
        $model = $this->provider->model ?? 'gemini-pro';
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=" . $this->provider->api_key;

        $contents = $this->formatMessages($messages);

        $payload = [
            'contents' => $contents,
            'generationConfig' => [
                'temperature' => $this->provider->temperature ?? 0.1,
                'maxOutputTokens' => $this->provider->max_tokens ?? 4096,
            ],
        ];

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
            ],
            CURLOPT_TIMEOUT => 120,
            CURLOPT_CONNECTTIMEOUT => 30,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($response === false) {
            throw new \RuntimeException("Gemini API request failed: {$curlError}");
        }

        if ($httpCode >= 400) {
            throw new \RuntimeException("Gemini API error (HTTP {$httpCode}): {$response}");
        }

        $decoded = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \RuntimeException('Failed to parse Gemini API response');
        }

        return $decoded;
    }

    public function parseResponse(array $response): string
    {
        return $response['candidates'][0]['content']['parts'][0]['text'] ?? '';
    }

    public function getTokenUsage(array $response): array
    {
        $metadata = $response['usageMetadata'] ?? [];

        return [
            'prompt_tokens' => $metadata['promptTokenCount'] ?? 0,
            'completion_tokens' => $metadata['candidatesTokenCount'] ?? 0,
            'total_tokens' => $metadata['totalTokenCount'] ?? 0,
        ];
    }

    private function formatMessages(array $messages): array
    {
        $contents = [];
        $systemInstruction = '';

        foreach ($messages as $message) {
            if ($message['role'] === 'system') {
                $systemInstruction = $message['content'];
                continue;
            }

            $role = $message['role'] === 'assistant' ? 'model' : 'user';

            $text = $message['content'];
            if (! empty($systemInstruction) && $role === 'user' && empty($contents)) {
                $text = $systemInstruction . "\n\n" . $text;
                $systemInstruction = '';
            }

            $contents[] = [
                'role' => $role,
                'parts' => [['text' => $text]],
            ];
        }

        return $contents;
    }
}
