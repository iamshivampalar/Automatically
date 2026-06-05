@extends('layouts.app')

@section('title', 'Edit Notification')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Edit Notification</h3>
        </div>
        <form action="/notifications/{{ $notification->id }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <!-- Recruitment Name -->
            <div>
                <label for="recruitment_name" class="block text-sm font-medium text-gray-700">Recruitment Name</label>
                <input type="text" name="recruitment_name" id="recruitment_name" value="{{ old('recruitment_name', $notification->recruitment_name) }}" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border">
                @error('recruitment_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Organization -->
            <div>
                <label for="organization" class="block text-sm font-medium text-gray-700">Organization</label>
                <input type="text" name="organization" id="organization" value="{{ old('organization', $notification->organization) }}"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border">
                @error('organization')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Advertisement Number -->
                <div>
                    <label for="advt_no" class="block text-sm font-medium text-gray-700">Advertisement Number</label>
                    <input type="text" name="advt_no" id="advt_no" value="{{ old('advt_no', $notification->advt_no) }}"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border">
                    @error('advt_no')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Total Vacancies -->
                <div>
                    <label for="total_vacancies" class="block text-sm font-medium text-gray-700">Total Vacancies</label>
                    <input type="number" name="total_vacancies" id="total_vacancies" value="{{ old('total_vacancies', $notification->total_vacancies) }}"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border">
                    @error('total_vacancies')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Qualification -->
            <div>
                <label for="qualification" class="block text-sm font-medium text-gray-700">Qualification</label>
                <textarea name="qualification" id="qualification" rows="2"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border">{{ old('qualification', $notification->qualification) }}</textarea>
                @error('qualification')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Age Limit -->
                <div>
                    <label for="age_limit" class="block text-sm font-medium text-gray-700">Age Limit</label>
                    <input type="text" name="age_limit" id="age_limit" value="{{ old('age_limit', $notification->age_limit) }}"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border">
                    @error('age_limit')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Salary -->
                <div>
                    <label for="salary" class="block text-sm font-medium text-gray-700">Salary</label>
                    <input type="text" name="salary" id="salary" value="{{ old('salary', $notification->salary) }}"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border">
                    @error('salary')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Fee -->
            <div>
                <label for="fee" class="block text-sm font-medium text-gray-700">Application Fee</label>
                <input type="text" name="fee" id="fee" value="{{ old('fee', $notification->fee) }}"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border">
                @error('fee')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Important Dates -->
            <div>
                <label for="important_dates" class="block text-sm font-medium text-gray-700">Important Dates (JSON)</label>
                <textarea name="important_dates" id="important_dates" rows="3"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border font-mono text-xs">{{ old('important_dates', is_array($notification->important_dates) ? json_encode($notification->important_dates, JSON_PRETTY_PRINT) : $notification->important_dates) }}</textarea>
                @error('important_dates')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- URLs -->
            <div>
                <label for="official_website" class="block text-sm font-medium text-gray-700">Official Website URL</label>
                <input type="url" name="official_website" id="official_website" value="{{ old('official_website', $notification->official_website) }}"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border">
                @error('official_website')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="apply_online_url" class="block text-sm font-medium text-gray-700">Apply Online URL</label>
                <input type="url" name="apply_online_url" id="apply_online_url" value="{{ old('apply_online_url', $notification->apply_online_url) }}"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border">
                @error('apply_online_url')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="pdf_link" class="block text-sm font-medium text-gray-700">PDF Link</label>
                <input type="url" name="pdf_link" id="pdf_link" value="{{ old('pdf_link', $notification->pdf_link) }}"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border">
                @error('pdf_link')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                <a href="/notifications/{{ $notification->id }}" class="text-sm text-gray-600 hover:text-gray-800">Cancel</a>
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
