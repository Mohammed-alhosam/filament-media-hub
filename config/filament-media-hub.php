<?php

return [
    'models' => [
        'media_asset' => \Ministry\FilamentMediaHub\Models\MediaAsset::class,
        'media_folder' => \Ministry\FilamentMediaHub\Models\MediaFolder::class,
        'media_usage' => \Ministry\FilamentMediaHub\Models\MediaUsage::class,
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

