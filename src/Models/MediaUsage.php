<?php

namespace Ministry\FilamentMediaHub\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Ministry\FilamentMediaHub\Support\MediaHub;

class MediaUsage extends Model
{
    use HasFactory;

    protected $fillable = [
        'media_asset_id',
        'usable_type',
        'usable_id',
        'context',
        'position',
        'meta',
    ];

    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'meta' => 'array',
        ];
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(MediaHub::mediaAssetModel(), 'media_asset_id');
    }

    public function usable(): MorphTo
    {
        return $this->morphTo();
    }
}




