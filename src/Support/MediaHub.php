<?php

namespace Ministry\FilamentMediaHub\Support;

use Ministry\FilamentMediaHub\Models\MediaAsset;
use Ministry\FilamentMediaHub\Models\MediaFolder;
use Ministry\FilamentMediaHub\Models\MediaUsage;

class MediaHub
{
    public static function mediaAssetModel(): string
    {
        return config('filament-media-hub.models.media_asset', MediaAsset::class);
    }

    public static function mediaFolderModel(): string
    {
        return config('filament-media-hub.models.media_folder', MediaFolder::class);
    }

    public static function mediaUsageModel(): string
    {
        return config('filament-media-hub.models.media_usage', MediaUsage::class);
    }

    public static function userModel(): string
    {
        return config('filament-media-hub.models.user')
            ?? config('auth.providers.users.model', \App\Models\User::class);
    }
}




