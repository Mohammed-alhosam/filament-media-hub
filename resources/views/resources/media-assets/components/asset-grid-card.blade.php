@php
    /** @var \App\Models\MediaAsset $asset */
    $typeLabels = [
        'image' => 'ط·آµط¸ث†ط·آ±ط·آ©',
        'video' => 'ط¸ظ¾ط¸ظ¹ط·آ¯ط¸ظ¹ط¸ث†',
        'document' => 'ط¸â€¦ط·آ³ط·ع¾ط¸â€ ط·آ¯',
    ];
    $size = \App\Filament\Resources\MediaAssets\Tables\MediaAssetsTable::formatBytes($asset->size);
    $canDeleteAsset = \App\Filament\Resources\MediaAssets\MediaAssetResource::canDelete($asset);
@endphp

<div class="media-asset-card">
    @if (! ($isTrashView ?? false))
        <label class="media-asset-select" title="ط·ع¾ط·آ­ط·آ¯ط¸ظ¹ط·آ¯ ط·آ§ط¸â€‍ط¸â€¦ط¸â€‍ط¸ظ¾">
            <input
                type="checkbox"
                value="{{ $asset->getKey() }}"
                wire:model.live="selectedAssetIds"
            >
        </label>
    @endif

    @if ($isTrashView ?? false)
        <button
            type="button"
            class="media-asset-action is-success"
            title="ط·آ§ط·آ³ط·ع¾ط·آ¹ط·آ§ط·آ¯ط·آ© ط·آ§ط¸â€‍ط¸â€¦ط¸â€‍ط¸ظ¾"
            wire:click="restoreAsset({{ $asset->getKey() }})"
        >
            <x-filament::icon icon="heroicon-o-arrow-uturn-right" class="fi-icon fi-size-sm" />
        </button>
    @elseif ($canDeleteAsset)
        <button
            type="button"
            class="media-asset-action is-danger"
            title="ط·آ­ط·آ°ط¸ظ¾ ط·آ§ط¸â€‍ط¸â€¦ط¸â€‍ط¸ظ¾"
            wire:click="deleteAsset({{ $asset->getKey() }})"
            wire:confirm="ط¸â€،ط¸â€‍ ط·ع¾ط·آ±ط¸ظ¹ط·آ¯ ط¸â€ ط¸â€ڑط¸â€‍ ط¸â€،ط·آ°ط·آ§ ط·آ§ط¸â€‍ط¸â€¦ط¸â€‍ط¸ظ¾ ط·آ¥ط¸â€‍ط¸â€° ط·آ³ط¸â€‍ط·آ© ط·آ§ط¸â€‍ط¸â€¦ط·آ­ط·آ°ط¸ث†ط¸ظ¾ط·آ§ط·ع¾ط·ع؛"
        >
            <x-filament::icon icon="heroicon-o-trash" class="fi-icon fi-size-sm" />
        </button>
    @else
        <span
            class="media-asset-action"
            style="opacity: 1; background: rgba(15, 23, 42, 0.82); cursor: default;"
            title="ط·آ§ط¸â€‍ط¸â€¦ط¸â€‍ط¸ظ¾ ط¸â€¦ط·آ³ط·ع¾ط·آ®ط·آ¯ط¸â€¦ ط·آ­ط·آ§ط¸â€‍ط¸ظ¹ط¸â€¹ط·آ§ ط¸ث†ط¸â€‍ط·آ§ ط¸ظ¹ط¸â€¦ط¸ئ’ط¸â€  ط·آ­ط·آ°ط¸ظ¾ط¸â€،"
        >
            <x-filament::icon icon="heroicon-o-lock-closed" class="fi-icon fi-size-sm" />
        </span>
    @endif

    @php
        $linkUrl = ($isTrashView ?? false)
            ? null
            : \App\Filament\Resources\MediaAssets\MediaAssetResource::getUrl('edit', ['record' => $asset], panel: 'admin');
    @endphp

    @if ($linkUrl)
        <a href="{{ $linkUrl }}" class="media-asset-thumb-link">
    @else
        <div class="media-asset-thumb-link">
    @endif
        <div class="media-asset-thumb">
            @if ($asset->previewUrl())
                <img
                    src="{{ $asset->previewUrl('thumbnail') }}"
                    alt="{{ $asset->displayTitle() }}"
                    loading="lazy"
                >
            @else
                <div class="media-asset-fallback">
                    <div class="media-asset-fallback-inner">
                        <div class="media-asset-fallback-icon">
                            @if ($asset->type === 'video')
                                <x-filament::icon icon="heroicon-o-play-circle" class="fi-icon fi-size-lg" />
                            @else
                                <x-filament::icon icon="heroicon-o-document-text" class="fi-icon fi-size-lg" />
                            @endif
                        </div>
                        <div class="media-asset-fallback-ext">{{ $asset->extension ?: 'file' }}</div>
                    </div>
                </div>
            @endif

            <div class="media-asset-overlay">
                <div class="media-asset-overlay-badges">
                    <span class="media-asset-badge">{{ strtoupper($asset->extension ?: '-') }}</span>
                    <span class="media-asset-badge">{{ $typeLabels[$asset->type] ?? 'ط¸â€¦ط¸â€‍ط¸ظ¾' }}</span>
                </div>

                <h3 class="media-asset-overlay-title">{{ $asset->displayTitle() }}</h3>

                <div class="media-asset-overlay-meta">
                    <span>{{ $asset->folder?->name ?? 'ط·آ¨ط·آ¯ط¸ث†ط¸â€  ط¸â€¦ط·آ¬ط¸â€‍ط·آ¯' }}</span>
                    <span>ط·آ§ط¸â€‍ط·آ­ط·آ¬ط¸â€¦: {{ $size }}</span>
                    <span>ط·آ§ط¸â€‍ط·آ§ط·آ³ط·ع¾ط·آ®ط·آ¯ط·آ§ط¸â€¦: {{ $asset->usages_count ?? 0 }}</span>
                    <span>{{ $asset->is_active ? 'ط¸â€ ط·آ´ط·آ·' : 'ط·ط›ط¸ظ¹ط·آ± ط¸â€ ط·آ´ط·آ·' }}</span>
                    <span>{{ ($isTrashView ?? false) ? $asset->deleted_at?->diffForHumans() : $asset->updated_at?->diffForHumans() }}</span>
                </div>
            </div>
        </div>
    @if ($linkUrl)
        </a>
    @else
        </div>
    @endif
</div>

