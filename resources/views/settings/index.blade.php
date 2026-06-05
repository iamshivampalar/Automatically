@extends('layouts.app')

@section('title', 'Settings')

@section('content')
<div class="space-y-6">
    <h3 class="text-lg font-semibold text-gray-800">Platform Settings</h3>

    <form action="/settings" method="POST">
        @csrf
        @method('PUT')

        <!-- General Settings -->
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <h4 class="text-md font-semibold text-gray-700">General</h4>
            </div>
            <div class="p-6 space-y-4">
                @foreach($settings->where('group', 'general') as $setting)
                    <div>
                        <label for="setting_{{ $setting->key }}" class="block text-sm font-medium text-gray-700">{{ $setting->label ?? $setting->key }}</label>
                        @if($setting->type === 'boolean')
                            <select name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}"
                                class="mt-1 block w-full md:w-1/2 rounded-md border-gray-300 shadow-sm text-sm px-3 py-2 border">
                                <option value="1" {{ $setting->value ? 'selected' : '' }}>Enabled</option>
                                <option value="0" {{ !$setting->value ? 'selected' : '' }}>Disabled</option>
                            </select>
                        @elseif($setting->type === 'text')
                            <textarea name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}" rows="3"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm px-3 py-2 border">{{ $setting->value }}</textarea>
                        @else
                            <input type="{{ $setting->type === 'number' ? 'number' : 'text' }}" name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}" value="{{ $setting->value }}"
                                class="mt-1 block w-full md:w-1/2 rounded-md border-gray-300 shadow-sm text-sm px-3 py-2 border">
                        @endif
                        @if($setting->description)
                            <p class="mt-1 text-xs text-gray-500">{{ $setting->description }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Crawling Settings -->
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <h4 class="text-md font-semibold text-gray-700">Crawling</h4>
            </div>
            <div class="p-6 space-y-4">
                @foreach($settings->where('group', 'crawling') as $setting)
                    <div>
                        <label for="setting_{{ $setting->key }}" class="block text-sm font-medium text-gray-700">{{ $setting->label ?? $setting->key }}</label>
                        @if($setting->type === 'boolean')
                            <select name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}"
                                class="mt-1 block w-full md:w-1/2 rounded-md border-gray-300 shadow-sm text-sm px-3 py-2 border">
                                <option value="1" {{ $setting->value ? 'selected' : '' }}>Enabled</option>
                                <option value="0" {{ !$setting->value ? 'selected' : '' }}>Disabled</option>
                            </select>
                        @elseif($setting->type === 'text')
                            <textarea name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}" rows="3"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm px-3 py-2 border">{{ $setting->value }}</textarea>
                        @else
                            <input type="{{ $setting->type === 'number' ? 'number' : 'text' }}" name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}" value="{{ $setting->value }}"
                                class="mt-1 block w-full md:w-1/2 rounded-md border-gray-300 shadow-sm text-sm px-3 py-2 border">
                        @endif
                        @if($setting->description)
                            <p class="mt-1 text-xs text-gray-500">{{ $setting->description }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <!-- AI Processing Settings -->
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <h4 class="text-md font-semibold text-gray-700">AI Processing</h4>
            </div>
            <div class="p-6 space-y-4">
                @foreach($settings->where('group', 'ai') as $setting)
                    <div>
                        <label for="setting_{{ $setting->key }}" class="block text-sm font-medium text-gray-700">{{ $setting->label ?? $setting->key }}</label>
                        @if($setting->type === 'boolean')
                            <select name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}"
                                class="mt-1 block w-full md:w-1/2 rounded-md border-gray-300 shadow-sm text-sm px-3 py-2 border">
                                <option value="1" {{ $setting->value ? 'selected' : '' }}>Enabled</option>
                                <option value="0" {{ !$setting->value ? 'selected' : '' }}>Disabled</option>
                            </select>
                        @elseif($setting->type === 'text')
                            <textarea name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}" rows="3"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm px-3 py-2 border">{{ $setting->value }}</textarea>
                        @else
                            <input type="{{ $setting->type === 'number' ? 'number' : 'text' }}" name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}" value="{{ $setting->value }}"
                                class="mt-1 block w-full md:w-1/2 rounded-md border-gray-300 shadow-sm text-sm px-3 py-2 border">
                        @endif
                        @if($setting->description)
                            <p class="mt-1 text-xs text-gray-500">{{ $setting->description }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Delivery Settings -->
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <h4 class="text-md font-semibold text-gray-700">Delivery</h4>
            </div>
            <div class="p-6 space-y-4">
                @foreach($settings->where('group', 'delivery') as $setting)
                    <div>
                        <label for="setting_{{ $setting->key }}" class="block text-sm font-medium text-gray-700">{{ $setting->label ?? $setting->key }}</label>
                        @if($setting->type === 'boolean')
                            <select name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}"
                                class="mt-1 block w-full md:w-1/2 rounded-md border-gray-300 shadow-sm text-sm px-3 py-2 border">
                                <option value="1" {{ $setting->value ? 'selected' : '' }}>Enabled</option>
                                <option value="0" {{ !$setting->value ? 'selected' : '' }}>Disabled</option>
                            </select>
                        @elseif($setting->type === 'text')
                            <textarea name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}" rows="3"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm px-3 py-2 border">{{ $setting->value }}</textarea>
                        @else
                            <input type="{{ $setting->type === 'number' ? 'number' : 'text' }}" name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}" value="{{ $setting->value }}"
                                class="mt-1 block w-full md:w-1/2 rounded-md border-gray-300 shadow-sm text-sm px-3 py-2 border">
                        @endif
                        @if($setting->description)
                            <p class="mt-1 text-xs text-gray-500">{{ $setting->description }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Maintenance Settings -->
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <h4 class="text-md font-semibold text-gray-700">Maintenance</h4>
            </div>
            <div class="p-6 space-y-4">
                @foreach($settings->where('group', 'maintenance') as $setting)
                    <div>
                        <label for="setting_{{ $setting->key }}" class="block text-sm font-medium text-gray-700">{{ $setting->label ?? $setting->key }}</label>
                        @if($setting->type === 'boolean')
                            <select name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}"
                                class="mt-1 block w-full md:w-1/2 rounded-md border-gray-300 shadow-sm text-sm px-3 py-2 border">
                                <option value="1" {{ $setting->value ? 'selected' : '' }}>Enabled</option>
                                <option value="0" {{ !$setting->value ? 'selected' : '' }}>Disabled</option>
                            </select>
                        @elseif($setting->type === 'text')
                            <textarea name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}" rows="3"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm px-3 py-2 border">{{ $setting->value }}</textarea>
                        @else
                            <input type="{{ $setting->type === 'number' ? 'number' : 'text' }}" name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}" value="{{ $setting->value }}"
                                class="mt-1 block w-full md:w-1/2 rounded-md border-gray-300 shadow-sm text-sm px-3 py-2 border">
                        @endif
                        @if($setting->description)
                            <p class="mt-1 text-xs text-gray-500">{{ $setting->description }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Save Button -->
        <div class="flex justify-end">
            <button type="submit" class="inline-flex items-center px-6 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                Save All Settings
            </button>
        </div>
    </form>
</div>
@endsection
