<?php

namespace Alhosam\FilamentMediaHub\Support;

use Alhosam\FilamentMediaHub\Models\MediaAsset;
use Alhosam\FilamentMediaHub\Models\MediaFolder;
use Alhosam\FilamentMediaHub\Models\MediaUsage;
use App\Models\User;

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
            ?? config('auth.providers.users.model', User::class);
    }
}
