@php
    /** @var \App\Models\MediaAsset $asset */
    $typeLabels = [
        'image' => 'صورة',
        'video' => 'فيديو',
        'document' => 'مستند',
    ];
    $size = \App\Filament\Resources\MediaAssets\Tables\MediaAssetsTable::formatBytes($asset->size);
    $canDeleteAsset = \App\Filament\Resources\MediaAssets\MediaAssetResource::canDelete($asset);
@endphp

<div class="media-asset-card">
    @if (! ($isTrashView ?? false))
        <label class="media-asset-select" title="تحديد الملف">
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
            title="استعادة الملف"
            wire:click="restoreAsset({{ $asset->getKey() }})"
        >
            <x-filament::icon icon="heroicon-o-arrow-uturn-right" class="fi-icon fi-size-sm" />
        </button>
    @elseif ($canDeleteAsset)
        <button
            type="button"
            class="media-asset-action is-danger"
            title="حذف الملف"
            wire:click="deleteAsset({{ $asset->getKey() }})"
            wire:confirm="هل تريد نقل هذا الملف إلى سلة المحذوفات؟"
        >
            <x-filament::icon icon="heroicon-o-trash" class="fi-icon fi-size-sm" />
        </button>
    @else
        <span
            class="media-asset-action"
            style="opacity: 1; background: rgba(15, 23, 42, 0.82); cursor: default;"
            title="الملف مستخدم حاليًا ولا يمكن حذفه"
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
                    <span class="media-asset-badge">{{ $typeLabels[$asset->type] ?? 'ملف' }}</span>
                </div>

                <h3 class="media-asset-overlay-title">{{ $asset->displayTitle() }}</h3>

                <div class="media-asset-overlay-meta">
                    <span>{{ $asset->folder?->name ?? 'بدون مجلد' }}</span>
                    <span>الحجم: {{ $size }}</span>
                    <span>الاستخدام: {{ $asset->usages_count ?? 0 }}</span>
                    <span>{{ $asset->is_active ? 'نشط' : 'غير نشط' }}</span>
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

