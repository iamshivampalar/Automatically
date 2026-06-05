<?php

namespace App\Services\AiProcessor;

use App\Contracts\AiProcessorInterface;
use App\Models\AiProvider;
use App\Models\AiUsageLog;
use App\Models\ProcessedNotification;
use App\Models\RawNotification;
use App\Services\AiProcessor\Providers\ClaudeProvider;
use App\Services\AiProcessor\Providers\GeminiProvider;
use App\Services\AiProcessor\Providers\OpenAiProvider;
use App\Services\AiProcessor\Providers\OpenRouterProvider;

class AiProcessorService implements AiProcessorInterface
{
    protected PromptBuilder $promptBuilder;

    public function __construct(PromptBuilder $promptBuilder)
    {
        $this->promptBuilder = $promptBuilder;
    }

    public function process(RawNotification $notification): ProcessedNotification
    {
        $provider = $this->getAvailableProvider();

        if ($provider === null) {
            throw new \RuntimeException('No AI provider available for processing');
        }

        $messages = $this->promptBuilder->buildExtractionPrompt(
            $notification->raw_content ?? '',
            $notification->content_type ?? 'html'
        );

        $startTime = microtime(true);
        $response = null;
        $usedProvider = $provider;

        try {
            $providerInstance = $this->createProviderInstance($provider);
            $response = $providerInstance->sendRequest($messages);
        } catch (\Throwable $e) {
            // Try fallback provider
            $fallbackProvider = $this->getFallbackProvider($provider->id);

            if ($fallbackProvider !== null) {
                $usedProvider = $fallbackProvider;
                $providerInstance = $this->createProviderInstance($fallbackProvider);
                $response = $providerInstance->sendRequest($messages);
            } else {
                $this->logUsage($provider, $notification, 0, 0, 0, microtime(true) - $startTime, 'failed', $e->getMessage());
                throw $e;
            }
        }

        $responseTimeMs = (int) ((microtime(true) - $startTime) * 1000);

        $providerInstance = $this->createProviderInstance($usedProvider);
        $content = $providerInstance->parseResponse($response);
        $tokenUsage = $providerInstance->getTokenUsage($response);

        $this->logUsage(
            $usedProvider,
            $notification,
            $tokenUsage['prompt_tokens'] ?? 0,
            $tokenUsage['completion_tokens'] ?? 0,
            $tokenUsage['total_tokens'] ?? 0,
            $responseTimeMs,
            'success'
        );

        $extractedData = $this->parseAiResponse($content);

        $processedNotification = ProcessedNotification::create([
            'raw_notification_id' => $notification->id,
            'recruitment_name' => $extractedData['recruitment_name'] ?? null,
            'organization' => $extractedData['organization'] ?? null,
            'advertisement_number' => $extractedData['advertisement_number'] ?? null,
            'vacancy_count' => $extractedData['vacancy_count'] ?? null,
            'qualification' => $extractedData['qualification'] ?? null,
            'age_limit' => $extractedData['age_limit'] ?? null,
            'salary' => $extractedData['salary'] ?? null,
            'application_fee' => $extractedData['application_fee'] ?? null,
            'important_dates' => $extractedData['important_dates'] ?? null,
            'selection_process' => $extractedData['selection_process'] ?? null,
            'official_website' => $extractedData['official_website'] ?? null,
            'apply_online_link' => $extractedData['apply_online_link'] ?? null,
            'notification_pdf_link' => $extractedData['notification_pdf_link'] ?? null,
            'ai_provider_used' => $usedProvider->provider,
            'ai_model_used' => $usedProvider->model,
            'ai_confidence_score' => $extractedData['confidence_score'] ?? null,
            'status' => 'draft',
            'is_duplicate' => false,
        ]);

        $notification->update(['status' => 'processed']);

        return $processedNotification;
    }

    public function getAvailableProvider(): ?AiProvider
    {
        $providers = AiProvider::active()
            ->ordered()
            ->get();

        foreach ($providers as $provider) {
            if ($this->isWithinRateLimit($provider)) {
                return $provider;
            }
        }

        return null;
    }

    private function getFallbackProvider(int $excludeId): ?AiProvider
    {
        return AiProvider::active()
            ->where('is_fallback', true)
            ->where('id', '!=', $excludeId)
            ->ordered()
            ->first();
    }

    private function createProviderInstance(AiProvider $provider): object
    {
        return match ($provider->provider) {
            'openai' => new OpenAiProvider($provider),
            'gemini' => new GeminiProvider($provider),
            'claude' => new ClaudeProvider($provider),
            'openrouter' => new OpenRouterProvider($provider),
            default => throw new \RuntimeException("Unsupported AI provider: {$provider->provider}"),
        };
    }

    private function isWithinRateLimit(AiProvider $provider): bool
    {
        if (empty($provider->rate_limit_per_minute)) {
            return true;
        }

        $recentUsageCount = AiUsageLog::where('ai_provider_id', $provider->id)
            ->where('created_at', '>=', now()->subMinute())
            ->count();

        return $recentUsageCount < $provider->rate_limit_per_minute;
    }

    private function parseAiResponse(string $content): array
    {
        // Try to extract JSON from the response
        $jsonMatch = null;

        // Look for JSON block in markdown code fence
        if (preg_match('/```json\s*\n?(.*?)\n?```/s', $content, $matches)) {
            $jsonMatch = $matches[1];
        }
        // Look for raw JSON object
        elseif (preg_match('/\{[^{}]*(?:\{[^{}]*\}[^{}]*)*\}/s', $content, $matches)) {
            $jsonMatch = $matches[0];
        }

        if ($jsonMatch === null) {
            return [];
        }

        $decoded = json_decode(trim($jsonMatch), true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return [];
        }

        return $decoded;
    }

    private function logUsage(
        AiProvider $provider,
        RawNotification $notification,
        int $requestTokens,
        int $responseTokens,
        int $totalTokens,
        float $responseTimeMs,
        string $status,
        ?string $errorMessage = null
    ): void {
        AiUsageLog::create([
            'ai_provider_id' => $provider->id,
            'raw_notification_id' => $notification->id,
            'request_tokens' => $requestTokens,
            'response_tokens' => $responseTokens,
            'total_tokens' => $totalTokens,
            'cost_estimate' => $this->estimateCost($provider, $totalTokens),
            'response_time_ms' => (int) $responseTimeMs,
            'status' => $status,
            'error_message' => $errorMessage,
        ]);
    }

    private function estimateCost(AiProvider $provider, int $totalTokens): float
    {
        // Approximate cost per 1000 tokens based on provider
        $costPer1000 = match ($provider->provider) {
            'openai' => 0.002,
            'gemini' => 0.001,
            'claude' => 0.003,
            'openrouter' => 0.002,
            default => 0.002,
        };

        return round(($totalTokens / 1000) * $costPer1000, 6);
    }
}
