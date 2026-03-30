<?php

namespace Alhosam\FilamentMediaHub\Models;

use Alhosam\FilamentMediaHub\Concerns\HasManagedMedia;
use Alhosam\FilamentMediaHub\Support\MediaHub;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Validation\ValidationException;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection as SpatieMediaCollection;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Translatable\HasTranslations;

class MediaAsset extends Model implements HasMedia
{
    use HasFactory;
    use HasManagedMedia {
        registerMediaConversions as protected registerManagedMediaConversions;
    }
    use HasTranslations;
    use HasUuids;
    use SoftDeletes;

    public array $translatable = ['title', 'alt_text', 'caption', 'description', 'credit'];

    protected $fillable = [
        'uuid',
        'folder_id',
        'title',
        'slug',
        'alt_text',
        'caption',
        'description',
        'credit',
        'type',
        'visibility',
        'disk',
        'extension',
        'mime_type',
        'size',
        'is_active',
        'meta',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'alt_text' => 'array',
            'caption' => 'array',
            'description' => 'array',
            'credit' => 'array',
            'size' => 'integer',
            'is_active' => 'boolean',
            'meta' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::deleting(function (self $asset): void {
            if ($asset->isForceDeleting()) {
                return;
            }

            if ($asset->usages()->exists()) {
                throw ValidationException::withMessages([
                    'asset' => 'ظ„ط§ ظٹظ…ظƒظ† ط­ط°ظپ ظ…ظ„ظپ ظˆط³ط§ط¦ط· ظ…ط³طھط®ط¯ظ…. ط£ط²ظ„ ط§ط±طھط¨ط§ط·ظ‡ ظ…ظ† ط§ظ„ظ…ط­طھظˆظ‰ ط£ظˆظ„ظ‹ط§ ط«ظ… ط£ط¹ط¯ ط§ظ„ظ…ط­ط§ظˆظ„ط©.',
                ]);
            }
        });
    }

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function folder(): BelongsTo
    {
        return $this->belongsTo(MediaHub::mediaFolderModel(), 'folder_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(MediaHub::userModel(), 'created_by');
    }

    public function usages(): HasMany
    {
        return $this->hasMany(MediaHub::mediaUsageModel(), 'media_asset_id');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(config('filament-media-hub.asset_collection', 'asset'))
            ->singleFile()
            ->acceptsMimeTypes([
                ...$this->imageMimeTypes(),
                'video/mp4',
                'video/webm',
                'application/pdf',
                'application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'application/vnd.ms-excel',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'application/vnd.ms-powerpoint',
                'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                'text/plain',
            ]);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        if ($media && ! str_starts_with($media->mime_type ?? '', 'image/')) {
            return;
        }

        $this->registerManagedMediaConversions($media);
    }

    public function source(): ?Media
    {
        return $this->getFirstMedia(config('filament-media-hub.asset_collection', 'asset'));
    }

    public function sourceItems(): SpatieMediaCollection
    {
        return $this->getMedia(config('filament-media-hub.asset_collection', 'asset'));
    }

    public function previewUrl(string $conversion = 'thumbnail'): ?string
    {
        $media = $this->source();

        if (! $media || ! str_starts_with($media->mime_type ?? '', 'image/')) {
            return null;
        }

        return $media->getAvailableUrl([$conversion, 'thumb', 'thumbnail', 'medium']) ?: $media->getUrl();
    }

    public function displayTitle(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $this->getTranslation('title', $locale, false)
            ?? $this->getTranslation('title', 'ar', false)
            ?? $this->getTranslation('title', 'en', false)
            ?? $this->slug
            ?? $this->uuid;
    }

    public function inferTypeFromMime(string $mimeType): string
    {
        return match (true) {
            str_starts_with($mimeType, 'image/') => 'image',
            str_starts_with($mimeType, 'video/') => 'video',
            default => 'document',
        };
    }

    protected function imageCollections(): array
    {
        return [config('filament-media-hub.asset_collection', 'asset')];
    }
}
