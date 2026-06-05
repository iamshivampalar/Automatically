<?php

namespace App\Http\Controllers;

use App\Models\CrawlLog;
use App\Models\Source;
use Illuminate\Http\Request;

class CrawlController extends Controller
{
    public function index(Request $request)
    {
        $query = CrawlLog::with('source');

        if ($request->filled('source_id')) {
            $query->where('source_id', $request->input('source_id'));
        }

        $crawls = $query->orderBy('created_at', 'desc')->paginate(20);
        $sources = Source::orderBy('name')->get();

        return view('crawls.index', compact('crawls', 'sources'));
    }

    public function show(CrawlLog $crawl)
    {
        $crawl->load(['source', 'rawNotifications']);

        return view('crawls.show', compact('crawl'));
    }

    public function trigger(Source $source)
    {
        dispatch(new \App\Jobs\CrawlSourceJob($source->id));

        return redirect()->back()->with('success', 'Crawl triggered for source: ' . $source->name);
    }
}
