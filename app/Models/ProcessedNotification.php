<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProcessedNotification extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'raw_notification_id',
        'recruitment_name',
        'organization',
        'advertisement_number',
        'vacancy_count',
        'qualification',
        'age_limit',
        'salary',
        'application_fee',
        'important_dates',
        'selection_process',
        'official_website',
        'apply_online_link',
        'notification_pdf_link',
        'ai_provider_used',
        'ai_model_used',
        'ai_confidence_score',
        'status',
        'is_duplicate',
        'published_at',
    ];

    protected $casts = [
        'application_fee' => 'array',
        'important_dates' => 'array',
        'is_duplicate' => 'boolean',
        'published_at' => 'datetime',
        'ai_confidence_score' => 'float',
    ];

    public function rawNotification(): BelongsTo
    {
        return $this->belongsTo(RawNotification::class);
    }

    public function duplicates(): HasMany
    {
        return $this->hasMany(Duplicate::class);
    }

    public function generatedImages(): HasMany
    {
        return $this->hasMany(GeneratedImage::class);
    }

    public function deliveryLogs(): HasMany
    {
        return $this->hasMany(DeliveryLog::class);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeDelivered($query)
    {
        return $query->where('status', 'delivered');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeReadyForDelivery($query)
    {
        return $query->where('status', 'approved')
            ->where('status', '!=', 'delivered');
    }
}
