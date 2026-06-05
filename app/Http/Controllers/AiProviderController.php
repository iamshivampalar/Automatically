<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAiProviderRequest;
use App\Models\AiProvider;
use App\Models\AiUsageLog;
use Illuminate\Http\Request;

class AiProviderController extends Controller
{
    public function index()
    {
        $providers = AiProvider::withCount('usageLogs')->orderBy('priority')->get();

        return view('ai-providers.index', compact('providers'));
    }

    public function create()
    {
        return view('ai-providers.create');
    }

    public function store(StoreAiProviderRequest $request)
    {
        $provider = AiProvider::create($request->validated());

        return redirect()->route('ai-providers.show', $provider)
            ->with('success', 'AI Provider created successfully.');
    }

    public function show(AiProvider $aiProvider)
    {
        return view('ai-providers.show', compact('aiProvider'));
    }

    public function edit(AiProvider $aiProvider)
    {
        return view('ai-providers.edit', compact('aiProvider'));
    }

    public function update(Request $request, AiProvider $aiProvider)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'provider' => 'sometimes|in:openai,gemini,claude,openrouter',
            'api_key' => 'sometimes|string',
            'model' => 'sometimes|string',
            'is_active' => 'sometimes|boolean',
            'is_fallback' => 'sometimes|boolean',
            'priority' => 'nullable|integer',
            'max_tokens' => 'nullable|integer|min:100|max:128000',
            'temperature' => 'nullable|numeric|min:0|max:2',
            'rate_limit_per_minute' => 'nullable|integer|min:1',
        ]);

        $aiProvider->update($validated);

        return redirect()->route('ai-providers.show', $aiProvider)
            ->with('success', 'AI Provider updated successfully.');
    }

    public function destroy(AiProvider $aiProvider)
    {
        $aiProvider->delete();

        return redirect()->route('ai-providers.index')
            ->with('success', 'AI Provider deleted successfully.');
    }

    public function usage(AiProvider $provider)
    {
        $stats = [
            'total_requests' => $provider->usageLogs()->count(),
            'total_tokens' => $provider->usageLogs()->sum('total_tokens'),
            'total_cost' => $provider->usageLogs()->sum('cost_estimate'),
            'success_count' => $provider->usageLogs()->successful()->count(),
            'failed_count' => $provider->usageLogs()->failed()->count(),
            'success_rate' => $provider->usageLogs()->count() > 0
                ? round(($provider->usageLogs()->successful()->count() / $provider->usageLogs()->count()) * 100, 2)
                : 0,
            'avg_response_time' => $provider->usageLogs()->avg('response_time_ms'),
        ];

        return view('ai-providers.usage', compact('provider', 'stats'));
    }
}
