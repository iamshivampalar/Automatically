@extends('layouts.app')

@section('title', 'Source Details')

@section('content')
<div class="space-y-6">
    <!-- Source Details Card -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-800">{{ $source->name }}</h3>
            <div class="space-x-2">
                <a href="/sources/{{ $source->id }}/edit" class="inline-flex items-center px-3 py-1.5 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">Edit</a>
                <form action="/sources/{{ $source->id }}/test" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700">Test Crawl</button>
                </form>
            </div>
        </div>
        <div class="p-6">
            <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                <div>
                    <dt class="text-sm font-medium text-gray-500">URL</dt>
                    <dd class="mt-1 text-sm text-gray-900 break-all">{{ $source->url }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Type</dt>
                    <dd class="mt-1"><span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">{{ $source->type }}</span></dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Crawl Frequency</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $source->crawl_frequency }} minutes</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Status</dt>
                    <dd class="mt-1">
                        @if($source->is_active)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Active</span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Inactive</span>
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Max Retries</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $source->max_retries }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Last Crawled</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $source->last_crawled_at ? $source->last_crawled_at->format('d M Y, H:i') : 'Never' }}</dd>
                </div>
                <div class="md:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Crawl Rules</dt>
                    <dd class="mt-1 text-sm text-gray-900 font-mono bg-gray-50 p-3 rounded-md">
                        {{ is_array($source->crawl_rules) ? json_encode($source->crawl_rules, JSON_PRETTY_PRINT) : ($source->crawl_rules ?: 'None configured') }}
                    </dd>
                </div>
            </dl>
        </div>
    </div>

    <!-- Recent Crawl Logs -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Recent Crawl Logs</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Started At</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pages Found</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Duration</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Error</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($crawlLogs ?? [] as $log)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $log->started_at->format('d M Y, H:i:s') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $log->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $log->status === 'failed' ? 'bg-red-100 text-red-800' : '' }}
                                    {{ $log->status === 'running' ? 'bg-blue-100 text-blue-800' : '' }}
                                ">{{ ucfirst($log->status) }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $log->pages_found ?? 0 }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $log->duration ? $log->duration . 's' : '-' }}</td>
                            <td class="px-6 py-4 text-sm text-red-600">{{ Str::limit($log->error_message, 50) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">No crawl logs yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Back Link -->
    <div>
        <a href="/sources" class="text-sm text-gray-600 hover:text-gray-800">Back to Sources</a>
    </div>
</div>
@endsection
