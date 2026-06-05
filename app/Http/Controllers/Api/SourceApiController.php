<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SourceResource;
use App\Models\Source;

class SourceApiController extends Controller
{
    public function index()
    {
        $sources = Source::orderBy('name')->get();

        return SourceResource::collection($sources);
    }

    public function show(int $id)
    {
        $source = Source::with(['crawlLogs' => function ($query) {
            $query->latest()->limit(1);
        }])->findOrFail($id);

        return new SourceResource($source);
    }
}
