<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    protected $fillable = [
        'image_generation_id',
        'user_id',
        'reason',
    ];

    public function image(): BelongsTo {
        return $this->belongsTo(ImageGeneration::class, 'image_generation_id');
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }
}
