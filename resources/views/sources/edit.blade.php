@extends('layouts.app')

@section('title', 'Edit Source')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Edit Source: {{ $source->name }}</h3>
        </div>
        <form action="/sources/{{ $source->id }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                <input type="text" name="name" id="name" value="{{ old('name', $source->name) }}" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border">
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- URL -->
            <div>
                <label for="url" class="block text-sm font-medium text-gray-700">URL</label>
                <input type="url" name="url" id="url" value="{{ old('url', $source->url) }}" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border">
                @error('url')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Type -->
            <div>
                <label for="type" class="block text-sm font-medium text-gray-700">Type</label>
                <select name="type" id="type" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border">
                    <option value="website" {{ old('type', $source->type) == 'website' ? 'selected' : '' }}>Website</option>
                    <option value="rss" {{ old('type', $source->type) == 'rss' ? 'selected' : '' }}>RSS Feed</option>
                    <option value="api" {{ old('type', $source->type) == 'api' ? 'selected' : '' }}>API</option>
                    <option value="pdf" {{ old('type', $source->type) == 'pdf' ? 'selected' : '' }}>PDF</option>
                    <option value="sitemap" {{ old('type', $source->type) == 'sitemap' ? 'selected' : '' }}>Sitemap</option>
                    <option value="telegram" {{ old('type', $source->type) == 'telegram' ? 'selected' : '' }}>Telegram</option>
                </select>
                @error('type')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Crawl Frequency -->
            <div>
                <label for="crawl_frequency" class="block text-sm font-medium text-gray-700">Crawl Frequency (minutes)</label>
                <input type="number" name="crawl_frequency" id="crawl_frequency" value="{{ old('crawl_frequency', $source->crawl_frequency) }}" min="1" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border">
                @error('crawl_frequency')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Max Retries -->
            <div>
                <label for="max_retries" class="block text-sm font-medium text-gray-700">Max Retries</label>
                <input type="number" name="max_retries" id="max_retries" value="{{ old('max_retries', $source->max_retries) }}" min="0" max="10"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border">
                @error('max_retries')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Crawl Rules -->
            <div>
                <label for="crawl_rules" class="block text-sm font-medium text-gray-700">Crawl Rules (JSON)</label>
                <textarea name="crawl_rules" id="crawl_rules" rows="4"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border font-mono text-xs">{{ old('crawl_rules', is_array($source->crawl_rules) ? json_encode($source->crawl_rules, JSON_PRETTY_PRINT) : $source->crawl_rules) }}</textarea>
                @error('crawl_rules')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                <a href="/sources" class="text-sm text-gray-600 hover:text-gray-800">Back to Sources</a>
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                    Update Source
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
