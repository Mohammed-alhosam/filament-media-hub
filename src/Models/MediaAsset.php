<?php

namespace Ministry\FilamentMediaHub\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Ministry\FilamentMediaHub\Concerns\HasMinistryMedia;
use Ministry\FilamentMediaHub\Support\MediaHub;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\MediaCollections\MediaCollection;
use Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection as SpatieMediaCollection;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Translatable\HasTranslations;

class MediaAsset extends Model implements HasMedia
{
    use HasFactory;
    use SoftDeletes;
    use HasTranslations;
    use HasUuids;
    use HasMinistryMedia {
        registerMediaConversions as protected registerMinistryMediaConversions;
    }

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
                    'asset' => 'لا يمكن حذف ملف وسائط مستخدم. أزل ارتباطه من المحتوى أولًا ثم أعد المحاولة.',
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

        $this->registerMinistryMediaConversions($media);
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




