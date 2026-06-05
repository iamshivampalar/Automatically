<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiUsageLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'ai_provider_id',
        'raw_notification_id',
        'request_tokens',
        'response_tokens',
        'total_tokens',
        'cost_estimate',
        'response_time_ms',
        'status',
        'error_message',
    ];

    protected $casts = [
        'cost_estimate' => 'float',
    ];

    public function aiProvider(): BelongsTo
    {
        return $this->belongsTo(AiProvider::class);
    }

    public function rawNotification(): BelongsTo
    {
        return $this->belongsTo(RawNotification::class);
    }

    public function scopeSuccessful($query)
    {
        return $query->where('status', 'success');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }
}
