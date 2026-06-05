<?php

namespace App\Http\Controllers;

use App\Models\ProcessedNotification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $query = ProcessedNotification::query();

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('organization')) {
            $query->where('organization', 'like', '%' . $request->input('organization') . '%');
        }

        $notifications = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('notifications.index', compact('notifications'));
    }

    public function show(ProcessedNotification $notification)
    {
        $notification->load(['rawNotification', 'deliveryLogs']);

        return view('notifications.show', compact('notification'));
    }

    public function edit(ProcessedNotification $notification)
    {
        return view('notifications.edit', compact('notification'));
    }

    public function update(Request $request, ProcessedNotification $notification)
    {
        $validated = $request->validate([
            'recruitment_name' => 'required|string|max:500',
            'organization' => 'required|string|max:255',
            'advertisement_number' => 'nullable|string|max:100',
            'vacancy_count' => 'nullable|integer|min:0',
            'qualification' => 'nullable|string',
            'age_limit' => 'nullable|string|max:255',
            'salary' => 'nullable|string|max:255',
            'application_fee' => 'nullable|array',
            'important_dates' => 'nullable|array',
            'selection_process' => 'nullable|string',
            'official_website' => 'nullable|url',
            'apply_online_link' => 'nullable|url',
            'notification_pdf_link' => 'nullable|url',
        ]);

        $notification->update($validated);

        return redirect()->route('notifications.show', $notification)
            ->with('success', 'Notification updated successfully.');
    }

    public function approve(ProcessedNotification $notification)
    {
        $notification->update(['status' => 'approved']);

        return redirect()->back()->with('success', 'Notification approved.');
    }

    public function reject(ProcessedNotification $notification)
    {
        $notification->update(['status' => 'rejected']);

        return redirect()->back()->with('success', 'Notification rejected.');
    }

    public function bulkApprove(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:processed_notifications,id',
        ]);

        ProcessedNotification::whereIn('id', $validated['ids'])
            ->update(['status' => 'approved']);

        return redirect()->back()->with('success', count($validated['ids']) . ' notifications approved.');
    }
}
