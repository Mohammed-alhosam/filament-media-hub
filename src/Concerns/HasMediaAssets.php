<?php

namespace Ministry\FilamentMediaHub\Concerns;

use Ministry\FilamentMediaHub\Models\MediaAsset;
use Ministry\FilamentMediaHub\Support\MediaHub;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Collection;

trait HasMediaAssets
{
    public function mediaAssetUsages(): MorphMany
    {
        return $this->morphMany(MediaHub::mediaUsageModel(), 'usable')
            ->orderBy('position')
            ->with('asset.media');
    }

    public function getMediaAssetsForContext(string $context): Collection
    {
        $this->loadMissing('mediaAssetUsages.asset.media');

        return $this->mediaAssetUsages
            ->where('context', $context)
            ->pluck('asset')
            ->filter(fn ($asset) => $asset instanceof MediaAsset && $asset->is_active)
            ->values();
    }

    public function getFirstMediaAssetForContext(string $context): ?MediaAsset
    {
        return $this->getMediaAssetsForContext($context)->first();
    }
}




