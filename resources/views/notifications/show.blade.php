@extends('layouts.app')

@section('title', 'Notification Details')

@section('content')
<div class="space-y-6">
    <!-- Action Buttons -->
    <div class="flex items-center justify-between">
        <a href="/notifications" class="text-sm text-gray-600 hover:text-gray-800">Back to Notifications</a>
        <div class="space-x-2">
            <a href="/notifications/{{ $notification->id }}/edit" class="inline-flex items-center px-3 py-1.5 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">Edit</a>
            @if($notification->status === 'pending')
                <form action="/notifications/{{ $notification->id }}/approve" method="POST" class="inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700">Approve</button>
                </form>
                <form action="/notifications/{{ $notification->id }}/reject" method="POST" class="inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700">Reject</button>
                </form>
            @endif
        </div>
    </div>

    <!-- Basic Info -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Basic Information</h3>
        </div>
        <div class="p-6">
            <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Recruitment Name</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $notification->recruitment_name }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Organization</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $notification->organization ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Advertisement Number</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $notification->advt_no ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Total Vacancies</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $notification->total_vacancies ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Status</dt>
                    <dd class="mt-1">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            {{ $notification->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                            {{ $notification->status === 'approved' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $notification->status === 'rejected' ? 'bg-red-100 text-red-800' : '' }}
                            {{ $notification->status === 'delivered' ? 'bg-blue-100 text-blue-800' : '' }}
                        ">{{ ucfirst($notification->status) }}</span>
                    </dd>
                </div>
            </dl>
        </div>
    </div>

    <!-- Details Section -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Details</h3>
        </div>
        <div class="p-6">
            <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Qualification</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $notification->qualification ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Age Limit</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $notification->age_limit ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Salary</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $notification->salary ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Application Fee</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $notification->fee ?? '-' }}</dd>
                </div>
                <div class="md:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Description</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $notification->description ?? '-' }}</dd>
                </div>
            </dl>
        </div>
    </div>

    <!-- Important Dates -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Important Dates</h3>
        </div>
        <div class="p-6">
            @if($notification->important_dates)
                <ul class="space-y-2">
                    @foreach((array) $notification->important_dates as $label => $date)
                        <li class="flex items-center text-sm">
                            <span class="font-medium text-gray-700 w-48">{{ $label }}:</span>
                            <span class="text-gray-900">{{ $date }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-sm text-gray-500">No important dates available.</p>
            @endif
        </div>
    </div>

    <!-- Links -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Links</h3>
        </div>
        <div class="p-6">
            <dl class="grid grid-cols-1 gap-y-4">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Official Website</dt>
                    <dd class="mt-1 text-sm">
                        @if($notification->official_website)
                            <a href="{{ $notification->official_website }}" target="_blank" class="text-blue-600 hover:text-blue-800 break-all">{{ $notification->official_website }}</a>
                        @else
                            <span class="text-gray-500">-</span>
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Apply Online</dt>
                    <dd class="mt-1 text-sm">
                        @if($notification->apply_online_url)
                            <a href="{{ $notification->apply_online_url }}" target="_blank" class="text-blue-600 hover:text-blue-800 break-all">{{ $notification->apply_online_url }}</a>
                        @else
                            <span class="text-gray-500">-</span>
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">PDF Link</dt>
                    <dd class="mt-1 text-sm">
                        @if($notification->pdf_link)
                            <a href="{{ $notification->pdf_link }}" target="_blank" class="text-blue-600 hover:text-blue-800 break-all">{{ $notification->pdf_link }}</a>
                        @else
                            <span class="text-gray-500">-</span>
                        @endif
                    </dd>
                </div>
            </dl>
        </div>
    </div>

    <!-- Meta Information -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Processing Metadata</h3>
        </div>
        <div class="p-6">
            <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                <div>
                    <dt class="text-sm font-medium text-gray-500">AI Provider</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $notification->ai_provider ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">AI Model</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $notification->ai_model ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Confidence Score</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                        {{ $notification->ai_confidence ? number_format($notification->ai_confidence * 100, 1) . '%' : '-' }}
                    </dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Processed At</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $notification->processed_at ? $notification->processed_at->format('d M Y, H:i:s') : '-' }}</dd>
                </div>
            </dl>
        </div>
    </div>

    <!-- Delivery Status -->
    @if($notification->deliveryLogs && $notification->deliveryLogs->count() > 0)
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">Delivery Status</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Endpoint</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Response Code</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Delivered At</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($notification->deliveryLogs as $delivery)
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ Str::limit($delivery->endpoint_url, 50) }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        {{ $delivery->status === 'delivered' ? 'bg-green-100 text-green-800' : '' }}
                                        {{ $delivery->status === 'failed' ? 'bg-red-100 text-red-800' : '' }}
                                        {{ $delivery->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    ">{{ ucfirst($delivery->status) }}</span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $delivery->response_code ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $delivery->delivered_at ? $delivery->delivered_at->format('d M Y, H:i') : '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
