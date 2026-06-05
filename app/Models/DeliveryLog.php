<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliveryLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'processed_notification_id',
        'endpoint_url',
        'method',
        'request_payload',
        'response_code',
        'response_body',
        'status',
        'attempts',
        'next_retry_at',
        'delivered_at',
    ];

    protected $casts = [
        'request_payload' => 'array',
        'next_retry_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    public function processedNotification(): BelongsTo
    {
        return $this->belongsTo(ProcessedNotification::class);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    public function scopeDelivered($query)
    {
        return $query->where('status', 'delivered');
    }

    public function scopeRetryable($query)
    {
        return $query->where('status', 'failed')
            ->where('next_retry_at', '<=', now());
    }
}
