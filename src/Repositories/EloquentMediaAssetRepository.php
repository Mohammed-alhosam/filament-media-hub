<?php

namespace Alhosam\FilamentMediaHub\Repositories;

use Alhosam\FilamentMediaHub\Contracts\MediaAssetRepositoryInterface;
use Alhosam\FilamentMediaHub\Models\MediaAsset;
use Alhosam\FilamentMediaHub\Support\MediaHub;

class EloquentMediaAssetRepository implements MediaAssetRepositoryInterface
{
    public function create(array $attributes): MediaAsset
    {
        $modelClass = MediaHub::mediaAssetModel();

        return $modelClass::query()->create($attributes);
    }

    public function update(MediaAsset $asset, array $attributes): MediaAsset
    {
        $asset->fill($attributes);
        $asset->save();

        return $asset->refresh();
    }

    public function findByUuid(string $uuid): ?MediaAsset
    {
        $modelClass = MediaHub::mediaAssetModel();

        return $modelClass::query()
            ->with(['folder', 'media', 'usages'])
            ->where('uuid', $uuid)
            ->first();
    }
}
