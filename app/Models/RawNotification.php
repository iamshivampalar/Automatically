<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class RawNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'source_id',
        'crawl_log_id',
        'url',
        'url_hash',
        'raw_content',
        'content_type',
        'file_path',
        'status',
    ];

    protected static function booted(): void
    {
        static::creating(function (RawNotification $notification) {
            if (empty($notification->url_hash) && ! empty($notification->url)) {
                $notification->url_hash = hash('sha256', $notification->url);
            }
        });
    }

    public function source(): BelongsTo
    {
        return $this->belongsTo(Source::class);
    }

    public function crawlLog(): BelongsTo
    {
        return $this->belongsTo(CrawlLog::class);
    }

    public function processedNotification(): HasOne
    {
        return $this->hasOne(ProcessedNotification::class);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeUnprocessed($query)
    {
        return $query->where('status', 'pending');
    }
}
