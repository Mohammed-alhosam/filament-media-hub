<?php

use Alhosam\FilamentMediaHub\Models\MediaAsset;
use Alhosam\FilamentMediaHub\Models\MediaFolder;
use Alhosam\FilamentMediaHub\Models\MediaUsage;

return [
    'models' => [
        'media_asset' => MediaAsset::class,
        'media_folder' => MediaFolder::class,
        'media_usage' => MediaUsage::class,
        'user' => null,
    ],

    'disk' => 'public',

    'asset_collection' => 'asset',

    'image_conversions' => [
        'thumbnail',
        'medium',
        'large',
    ],

    'library_only_by_default' => true,

    'accepted_mime_types' => [
        'image' => ['image/jpeg', 'image/png', 'image/webp', 'image/avif', 'image/gif'],
        'video' => ['video/mp4', 'video/webm'],
        'document' => [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/vnd.ms-powerpoint',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'text/plain',
        ],
    ],
];
