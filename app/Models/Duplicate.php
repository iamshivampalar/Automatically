<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Duplicate extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'processed_notification_id',
        'original_notification_id',
        'detection_level',
        'similarity_score',
    ];

    protected $casts = [
        'similarity_score' => 'float',
    ];

    public function processedNotification(): BelongsTo
    {
        return $this->belongsTo(ProcessedNotification::class);
    }

    public function originalNotification(): BelongsTo
    {
        return $this->belongsTo(ProcessedNotification::class, 'original_notification_id');
    }
}
