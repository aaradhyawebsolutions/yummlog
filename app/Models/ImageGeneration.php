<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ImageGeneration extends Model
{
    protected $fillable = [
        'started_at',
        'completed_at',
        'processing_time_ms',
        'status',
        'error_message',
        'prompt',
        'caption',
        'cost_usd',
        'size',
        'quality',
        'image_path',
        'model',
        'output_format',
        'n',
        'usage',
        'image_path',
        'user_id',
        'is_public',
        'is_published',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'cost_usd' => 'decimal:6',
        'is_public' => 'boolean',
        'is_published' => 'boolean',
        'usage' => 'array',
        'n' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function likes()
    {
        return $this->belongsToMany(
            User::class,
            'image_likes',
            'image_generation_id',
            'user_id'
        )->withTimestamps();
    }
    
    public function reports(): HasMany {
        return $this->hasMany(Report::class);
    }
}
