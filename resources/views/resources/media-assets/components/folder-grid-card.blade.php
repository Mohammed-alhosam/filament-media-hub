@php
    /** @var \App\Models\MediaFolder $folder */
@endphp

<div class="media-folder-card-shell">
    @if ($isTrashView ?? false)
        <div class="media-folder-card">
            <span class="media-folder-card-main">
                <span class="media-folder-icon">
                    <x-filament::icon icon="heroicon-o-folder" class="fi-icon fi-size-lg" />
                </span>
                <span>
                    <span class="media-folder-name">{{ $folder->name }}</span>
                    <span class="media-folder-meta">ط¸â€¦ط·آ¬ط¸â€‍ط·آ¯ ط¸â€¦ط·آ­ط·آ°ط¸ث†ط¸ظ¾ ط¸ظ¹ط¸â€¦ط¸ئ’ط¸â€  ط·آ§ط·آ³ط·ع¾ط·آ¹ط·آ§ط·آ¯ط·ع¾ط¸â€،</span>
                </span>
            </span>

            <span class="media-folder-count">{{ $folder->assets_count }}</span>
        </div>

        <div class="media-folder-actions" style="opacity: 1;">
            <button
                type="button"
                class="media-folder-action is-success"
                title="ط·آ§ط·آ³ط·ع¾ط·آ¹ط·آ§ط·آ¯ط·آ© ط·آ§ط¸â€‍ط¸â€¦ط·آ¬ط¸â€‍ط·آ¯"
                wire:click.prevent.stop="restoreFolder({{ $folder->getKey() }})"
            >
                <x-filament::icon icon="heroicon-o-arrow-uturn-right" class="fi-icon fi-size-sm" />
            </button>
        </div>
    @else
        <a
            href="{{ $this->getLibraryUrl(['folder' => $folder->getKey(), 'mediaPage' => null]) }}"
            class="media-folder-card"
        >
            <span class="media-folder-card-main">
                <span class="media-folder-icon">
                    <x-filament::icon icon="heroicon-o-folder" class="fi-icon fi-size-lg" />
                </span>
                <span>
                    <span class="media-folder-name">{{ $folder->name }}</span>
                    <span class="media-folder-meta">
                        {{ $folder->children_count ? 'ط¸ظ¹ط·ع¾ط·آ¶ط¸â€¦ط¸â€  ط¸â€¦ط·آ¬ط¸â€‍ط·آ¯ط·آ§ط·ع¾ ط¸ظ¾ط·آ±ط·آ¹ط¸ظ¹ط·آ©' : 'ط¸â€¦ط·آ¬ط¸â€‍ط·آ¯ ط¸ث†ط·آ³ط·آ§ط·آ¦ط·آ·' }}
                    </span>
                </span>
            </span>

            <span class="media-folder-count">{{ $folder->assets_count }}</span>
        </a>

        <div class="media-folder-actions">
            <button
                type="button"
                class="media-folder-action"
                title="ط·ع¾ط·آ¹ط·آ¯ط¸ظ¹ط¸â€‍ ط·آ§ط¸â€‍ط¸â€¦ط·آ¬ط¸â€‍ط·آ¯"
                wire:click.prevent.stop="openEditFolderModal({{ $folder->getKey() }})"
            >
                <x-filament::icon icon="heroicon-o-pencil-square" class="fi-icon fi-size-sm" />
            </button>

            <button
                type="button"
                class="media-folder-action is-danger"
                title="ط·آ­ط·آ°ط¸ظ¾ ط·آ§ط¸â€‍ط¸â€¦ط·آ¬ط¸â€‍ط·آ¯"
                wire:click.prevent.stop="requestDeleteFolder({{ $folder->getKey() }})"
            >
                <x-filament::icon icon="heroicon-o-trash" class="fi-icon fi-size-sm" />
            </button>
        </div>
    @endif
</div>

