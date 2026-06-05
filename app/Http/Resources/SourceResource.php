<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SourceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'url' => $this->url,
            'type' => $this->type,
            'crawl_frequency' => $this->crawl_frequency,
            'is_active' => $this->is_active,
            'last_crawled_at' => $this->last_crawled_at?->toISOString(),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
