<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GeneratedImage extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'processed_notification_id',
        'image_type',
        'file_path',
        'file_size',
        'generation_params',
    ];

    protected $casts = [
        'generation_params' => 'array',
    ];

    public function processedNotification(): BelongsTo
    {
        return $this->belongsTo(ProcessedNotification::class);
    }
}
