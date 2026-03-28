<?php

namespace Ministry\FilamentMediaHub\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Ministry\FilamentMediaHub\Contracts\MediaAssetRepositoryInterface;
use Ministry\FilamentMediaHub\Models\MediaAsset;
use Ministry\FilamentMediaHub\Support\MediaHub;

class MediaAssetService
{
    public function __construct(
        protected MediaAssetRepositoryInterface $assets,
    ) {
    }

    public function createFromUploadedFile(UploadedFile $file, array $attributes = []): MediaAsset
    {
        $title = Arr::get($attributes, 'title', [
            'ar' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
            'en' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
        ]);

        $asset = $this->assets->create([
            'folder_id' => Arr::get($attributes, 'folder_id'),
            'title' => $title,
            'slug' => $this->generateUniqueSlug($title),
            'alt_text' => Arr::get($attributes, 'alt_text'),
            'caption' => Arr::get($attributes, 'caption'),
            'description' => Arr::get($attributes, 'description'),
            'credit' => Arr::get($attributes, 'credit'),
            'type' => $this->inferType($file->getMimeType()),
            'visibility' => Arr::get($attributes, 'visibility', 'public'),
            'disk' => Arr::get($attributes, 'disk', config('filament-media-hub.disk', 'public')),
            'extension' => $file->getClientOriginalExtension(),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'is_active' => Arr::get($attributes, 'is_active', true),
            'meta' => Arr::get($attributes, 'meta', []),
            'created_by' => Auth::id(),
        ]);

        $asset
            ->addMedia($file)
            ->usingName($asset->displayTitle())
            ->usingFileName($file->hashName())
            ->toMediaCollection(config('filament-media-hub.asset_collection', 'asset'), $asset->disk);

        return $asset->refresh();
    }

    /**
     * @param  iterable<UploadedFile>  $files
     * @return Collection<int, MediaAsset>
     */
    public function createManyFromUploadedFiles(iterable $files, array $attributes = []): Collection
    {
        $files = collect($files)
            ->filter(fn (mixed $file): bool => $file instanceof UploadedFile)
            ->values();

        $perFileAttributes = collect(Arr::pull($attributes, 'upload_items', []))
            ->filter(fn (mixed $item): bool => is_array($item))
            ->values();

        return $files->map(function (UploadedFile $file, int $index) use ($attributes, $perFileAttributes): MediaAsset {
            $fileAttributes = array_replace_recursive(
                $attributes,
                $perFileAttributes->get($index, []),
            );

            return $this->createFromUploadedFile($file, $fileAttributes);
        });
    }

    public function attachToModel(
        MediaAsset $asset,
        Model $model,
        ?string $context = null,
        ?int $position = null,
        array $meta = [],
    ): Model {
        return $asset->usages()->create([
            'usable_type' => $model->getMorphClass(),
            'usable_id' => $model->getKey(),
            'context' => $context,
            'position' => $position,
            'meta' => $meta,
        ]);
    }

    public function syncContext(
        Model $model,
        string $context,
        array $existingAssetIds = [],
        array $uploadedFiles = [],
    ): void {
        $newAssetIds = collect($uploadedFiles)
            ->map(fn (UploadedFile $file) => $this->createFromUploadedFile($file)->getKey())
            ->all();

        $assetIds = collect([...$existingAssetIds, ...$newAssetIds])
            ->filter()
            ->unique()
            ->values()
            ->all();

        $usageModel = MediaHub::mediaUsageModel();
        $assetModel = MediaHub::mediaAssetModel();

        $usageModel::query()
            ->where('usable_type', $model->getMorphClass())
            ->where('usable_id', $model->getKey())
            ->where('context', $context)
            ->delete();

        foreach ($assetIds as $index => $assetId) {
            $asset = $assetModel::query()->find($assetId);

            if (! $asset) {
                continue;
            }

            $this->attachToModel($asset, $model, $context, $index + 1);
        }
    }

    protected function inferType(?string $mimeType): string
    {
        return match (true) {
            str_starts_with((string) $mimeType, 'image/') => 'image',
            str_starts_with((string) $mimeType, 'video/') => 'video',
            default => 'document',
        };
    }

    protected function generateUniqueSlug(array|string $title): string
    {
        $assetModel = MediaHub::mediaAssetModel();
        $source = is_array($title)
            ? ($title['ar'] ?? $title['en'] ?? 'media-asset')
            : $title;

        $baseSlug = Str::slug(Str::limit((string) $source, 120, '')) ?: 'media-asset';
        $slug = $baseSlug;
        $index = 1;

        while ($assetModel::query()->where('slug', $slug)->exists()) {
            $index++;
            $slug = "{$baseSlug}-{$index}";
        }

        return $slug;
    }
}




