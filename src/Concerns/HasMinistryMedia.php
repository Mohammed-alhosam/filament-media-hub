<?php

namespace Ministry\FilamentMediaHub\Concerns;

use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\MediaCollection;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

trait HasMinistryMedia
{
    use InteractsWithMedia;

    protected function registerSingleImageCollection(string $name): MediaCollection
    {
        return $this
            ->addMediaCollection($name)
            ->acceptsMimeTypes($this->imageMimeTypes())
            ->singleFile()
            ->withResponsiveImages();
    }

    protected function registerImageGalleryCollection(string $name = 'gallery'): MediaCollection
    {
        return $this
            ->addMediaCollection($name)
            ->acceptsMimeTypes($this->imageMimeTypes())
            ->withResponsiveImages();
    }

    protected function registerDocumentCollection(string $name = 'documents'): MediaCollection
    {
        return $this
            ->addMediaCollection($name)
            ->acceptsMimeTypes([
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
        foreach ($this->imageConversions() as [$name, $width, $height, $quality, $responsive]) {
            $conversion = $this
                ->addMediaConversion($name)
                ->fit(Fit::Crop, $width, $height)
                ->format('webp')
                ->quality($quality)
                ->queued()
                ->performOnCollections(...$this->imageCollections());

            if ($responsive) {
                $conversion->withResponsiveImages();
            }
        }
    }

    protected function imageCollections(): array
    {
        return ['featured', 'gallery', 'hero', 'avatar'];
    }

    protected function imageConversions(): array
    {
        return [
            ['thumb', 400, 300, 82, false],
            ['thumbnail', 480, 360, 82, false],
            ['medium', 960, 720, 84, true],
            ['large', 1600, 1200, 86, true],
        ];
    }

    protected function imageMimeTypes(): array
    {
        return [
            'image/jpeg',
            'image/png',
            'image/webp',
            'image/avif',
            'image/gif',
        ];
    }
}




