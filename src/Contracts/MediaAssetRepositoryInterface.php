<?php

namespace Alhosam\FilamentMediaHub\Contracts;

use Alhosam\FilamentMediaHub\Models\MediaAsset;

interface MediaAssetRepositoryInterface
{
    public function create(array $attributes): MediaAsset;

    public function update(MediaAsset $asset, array $attributes): MediaAsset;

    public function findByUuid(string $uuid): ?MediaAsset;
}
