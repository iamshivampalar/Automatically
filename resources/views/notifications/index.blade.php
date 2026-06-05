@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="space-y-6">
    <!-- Filter Bar -->
    <div class="bg-white rounded-lg shadow p-4">
        <form action="/notifications" method="GET" class="flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Status</label>
                <select name="status" class="rounded-md border-gray-300 shadow-sm text-sm px-3 py-2 border">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Organization</label>
                <input type="text" name="organization" value="{{ request('organization') }}" placeholder="Filter by organization"
                    class="rounded-md border-gray-300 shadow-sm text-sm px-3 py-2 border">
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
        </form>
    </div>

    <!-- Bulk Actions -->
    <form action="/notifications/bulk-approve" method="POST" id="bulk-form">
        @csrf
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-800">Processed Notifications</h3>
            <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700">
                Bulk Approve Selected
            </button>
        </div>

        <!-- Notifications Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden mt-4">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left">
                            <input type="checkbox" id="select-all" class="rounded border-gray-300">
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Recruitment Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Organization</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vacancies</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">AI Confidence</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($notifications as $notification)
                        <tr>
                            <td class="px-6 py-4">
                                <input type="checkbox" name="notification_ids[]" value="{{ $notification->id }}" class="bulk-checkbox rounded border-gray-300">
                            </td>
                            <td class="px-6 py-4">
                                <a href="/notifications/{{ $notification->id }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">
                                    {{ Str::limit($notification->recruitment_name, 40) }}
                                </a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $notification->organization ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $notification->total_vacancies ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $notification->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $notification->status === 'approved' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $notification->status === 'rejected' ? 'bg-red-100 text-red-800' : '' }}
                                    {{ $notification->status === 'delivered' ? 'bg-blue-100 text-blue-800' : '' }}
                                ">{{ ucfirst($notification->status) }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $notification->ai_confidence ? number_format($notification->ai_confidence * 100, 1) . '%' : '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $notification->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                                <a href="/notifications/{{ $notification->id }}" class="text-blue-600 hover:text-blue-900">View</a>
                                <a href="/notifications/{{ $notification->id }}/edit" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                @if($notification->status === 'pending')
                                    <form action="/notifications/{{ $notification->id }}/approve" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-green-600 hover:text-green-900">Approve</button>
                                    </form>
                                    <form action="/notifications/{{ $notification->id }}/reject" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-red-600 hover:text-red-900">Reject</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-4 text-center text-sm text-gray-500">No notifications found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </form>

    <!-- Pagination -->
    @if(isset($notifications) && $notifications->hasPages())
        <div class="mt-4">
            {{ $notifications->appends(request()->query())->links() }}
        </div>
    @endif
</div>

@section('scripts')
<script>
    document.getElementById('select-all').addEventListener('change', function() {
        document.querySelectorAll('.bulk-checkbox').forEach(cb => cb.checked = this.checked);
    });
</script>
@endsection
@endsection
