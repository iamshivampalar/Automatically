@extends('layouts.app')

@section('title', 'System Logs')

@section('content')
<div class="space-y-6">
    <!-- Filter Bar -->
    <div class="bg-white rounded-lg shadow p-4">
        <form action="/logs" method="GET" class="flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Level</label>
                <select name="level" class="rounded-md border-gray-300 shadow-sm text-sm px-3 py-2 border">
                    <option value="">All Levels</option>
                    <option value="info" {{ request('level') == 'info' ? 'selected' : '' }}>Info</option>
                    <option value="warning" {{ request('level') == 'warning' ? 'selected' : '' }}>Warning</option>
                    <option value="error" {{ request('level') == 'error' ? 'selected' : '' }}>Error</option>
                    <option value="critical" {{ request('level') == 'critical' ? 'selected' : '' }}>Critical</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Category</label>
                <select name="category" class="rounded-md border-gray-300 shadow-sm text-sm px-3 py-2 border">
                    <option value="">All Categories</option>
                    <option value="crawl" {{ request('category') == 'crawl' ? 'selected' : '' }}>Crawl</option>
                    <option value="ai" {{ request('category') == 'ai' ? 'selected' : '' }}>AI Processing</option>
                    <option value="delivery" {{ request('category') == 'delivery' ? 'selected' : '' }}>Delivery</option>
                    <option value="system" {{ request('category') == 'system' ? 'selected' : '' }}>System</option>
                    <option value="queue" {{ request('category') == 'queue' ? 'selected' : '' }}>Queue</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Date From</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                    class="rounded-md border-gray-300 shadow-sm text-sm px-3 py-2 border">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Date To</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}"
                    class="rounded-md border-gray-300 shadow-sm text-sm px-3 py-2 border">
            </div>
            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-600 text-white text-sm font-medium rounded-md hover:bg-gray-700">Filter</button>
            <a href="/logs" class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-300">Clear</a>
        </form>
    </div>

    <!-- Logs Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Timestamp</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Level</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Message</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Context</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($logs as $log)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $log->created_at->format('d M Y, H:i:s') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $log->level === 'info' ? 'bg-blue-100 text-blue-800' : '' }}
                                {{ $log->level === 'warning' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $log->level === 'error' ? 'bg-red-100 text-red-800' : '' }}
                                {{ $log->level === 'critical' ? 'bg-purple-100 text-purple-800' : '' }}
                            ">{{ ucfirst($log->level) }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">{{ $log->category }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ Str::limit($log->message, 80) }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            @if($log->context)
                                <details class="cursor-pointer">
                                    <summary class="text-blue-600 hover:text-blue-800 text-xs">Show Context</summary>
                                    <pre class="mt-2 p-2 bg-gray-50 rounded text-xs overflow-x-auto max-w-xs">{{ is_array($log->context) ? json_encode($log->context, JSON_PRETTY_PRINT) : $log->context }}</pre>
                                </details>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">No logs found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if(isset($logs) && $logs->hasPages())
        <div class="mt-4">
            {{ $logs->appends(request()->query())->links() }}
        </div>
    @endif
</div>
@endsection
