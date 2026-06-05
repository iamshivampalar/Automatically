@extends('layouts.app')

@section('title', 'Add AI Provider')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Add AI Provider</h3>
        </div>
        <form action="/ai-providers" method="POST" class="p-6 space-y-6">
            @csrf

            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border">
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Provider -->
            <div>
                <label for="provider" class="block text-sm font-medium text-gray-700">Provider</label>
                <select name="provider" id="provider" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border">
                    <option value="">Select Provider</option>
                    <option value="openai" {{ old('provider') == 'openai' ? 'selected' : '' }}>OpenAI</option>
                    <option value="gemini" {{ old('provider') == 'gemini' ? 'selected' : '' }}>Google Gemini</option>
                    <option value="claude" {{ old('provider') == 'claude' ? 'selected' : '' }}>Anthropic Claude</option>
                    <option value="openrouter" {{ old('provider') == 'openrouter' ? 'selected' : '' }}>OpenRouter</option>
                </select>
                @error('provider')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- API Key -->
            <div>
                <label for="api_key" class="block text-sm font-medium text-gray-700">API Key</label>
                <input type="password" name="api_key" id="api_key" value="{{ old('api_key') }}" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border">
                @error('api_key')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Model -->
            <div>
                <label for="model" class="block text-sm font-medium text-gray-700">Model</label>
                <input type="text" name="model" id="model" value="{{ old('model') }}" required placeholder="e.g., gpt-4, gemini-pro, claude-3-sonnet-20240229"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border">
                @error('model')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Priority -->
                <div>
                    <label for="priority" class="block text-sm font-medium text-gray-700">Priority</label>
                    <input type="number" name="priority" id="priority" value="{{ old('priority', 1) }}" min="1" max="100"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border">
                    <p class="mt-1 text-xs text-gray-500">Lower number = higher priority</p>
                    @error('priority')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Max Tokens -->
                <div>
                    <label for="max_tokens" class="block text-sm font-medium text-gray-700">Max Tokens</label>
                    <input type="number" name="max_tokens" id="max_tokens" value="{{ old('max_tokens', 4096) }}" min="100"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border">
                    @error('max_tokens')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Temperature -->
            <div>
                <label for="temperature" class="block text-sm font-medium text-gray-700">Temperature</label>
                <input type="number" name="temperature" id="temperature" value="{{ old('temperature', 0.3) }}" min="0" max="2" step="0.1"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border">
                <p class="mt-1 text-xs text-gray-500">0 = deterministic, 2 = creative. For data extraction, use 0.1-0.3.</p>
                @error('temperature')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Is Fallback -->
            <div class="flex items-center">
                <input type="checkbox" name="is_fallback" id="is_fallback" value="1" {{ old('is_fallback') ? 'checked' : '' }}
                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                <label for="is_fallback" class="ml-2 block text-sm text-gray-700">Use as fallback provider</label>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                <a href="/ai-providers" class="text-sm text-gray-600 hover:text-gray-800">Back to Providers</a>
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                    Create Provider
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
