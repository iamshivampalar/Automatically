<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Source extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'url',
        'type',
        'crawl_frequency',
        'is_active',
        'last_crawled_at',
        'crawl_rules',
        'retry_count',
        'max_retries',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_crawled_at' => 'datetime',
        'crawl_rules' => 'array',
    ];

    public function crawlLogs(): HasMany
    {
        return $this->hasMany(CrawlLog::class);
    }

    public function rawNotifications(): HasMany
    {
        return $this->hasMany(RawNotification::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopeDueForCrawl($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('last_crawled_at')
                    ->orWhereRaw('last_crawled_at < NOW() - INTERVAL crawl_frequency MINUTE');
            });
    }
}
