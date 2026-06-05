<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSourceRequest;
use App\Http\Requests\UpdateSourceRequest;
use App\Models\Source;
use Illuminate\Http\Request;

class SourceController extends Controller
{
    public function index(Request $request)
    {
        $query = Source::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->input('search') . '%');
        }

        if ($request->filled('type')) {
            $query->byType($request->input('type'));
        }

        if ($request->filled('status')) {
            if ($request->input('status') === 'active') {
                $query->active();
            } else {
                $query->where('is_active', false);
            }
        }

        $sources = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('sources.index', compact('sources'));
    }

    public function create()
    {
        return view('sources.create');
    }

    public function store(StoreSourceRequest $request)
    {
        $source = Source::create($request->validated());

        return redirect()->route('sources.show', $source)
            ->with('success', 'Source created successfully.');
    }

    public function show(Source $source)
    {
        $source->load(['crawlLogs' => function ($query) {
            $query->latest()->limit(10);
        }]);

        return view('sources.show', compact('source'));
    }

    public function edit(Source $source)
    {
        return view('sources.edit', compact('source'));
    }

    public function update(UpdateSourceRequest $request, Source $source)
    {
        $source->update($request->validated());

        return redirect()->route('sources.show', $source)
            ->with('success', 'Source updated successfully.');
    }

    public function destroy(Source $source)
    {
        $source->delete();

        return redirect()->route('sources.index')
            ->with('success', 'Source deleted successfully.');
    }

    public function enable(Source $source)
    {
        $source->update(['is_active' => true]);

        return redirect()->back()->with('success', 'Source enabled.');
    }

    public function disable(Source $source)
    {
        $source->update(['is_active' => false]);

        return redirect()->back()->with('success', 'Source disabled.');
    }

    public function test(Source $source)
    {
        dispatch(new \App\Jobs\CrawlSourceJob($source->id));

        return redirect()->back()->with('success', 'Test crawl dispatched for source: ' . $source->name);
    }
}
