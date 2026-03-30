@php
    /** @var \App\Models\MediaAsset|null $activeAsset */
    $formatBytes = function (int $bytes): string {
        if ($bytes <= 0) {
            return '0 KB';
        }

        $units = ['B', 'KB', 'MB', 'GB'];
        $power = min((int) floor(log($bytes, 1024)), count($units) - 1);
        $value = $bytes / (1024 ** $power);

        return number_format($value, $power === 0 ? 0 : 1) . ' ' . $units[$power];
    };

    $accept = implode(',', $pickerAcceptedMimeTypes ?? []);
@endphp

<div class="media-hub-modal-picker">
    <div class="media-hub-modal-picker__sticky-actions">
        <div class="media-hub-modal-picker__sticky-summary">
            <strong>{{ $pickerLabel }}</strong>
            <span>{{ $isMultiplePicker ? 'ط·آ§ط·آ®ط·ع¾ط¸ظ¹ط·آ§ط·آ± ط¸â€¦ط·ع¾ط·آ¹ط·آ¯ط·آ¯' : 'ط·آ§ط·آ®ط·ع¾ط¸ظ¹ط·آ§ط·آ± ط¸â€¦ط¸ظ¾ط·آ±ط·آ¯' }}</span>
            <span>{{ count($selectedIds) }} ط¸â€¦ط·آ­ط·آ¯ط·آ¯</span>
        </div>

        <div class="media-hub-modal-picker__sticky-buttons">
            <button
                type="button"
                wire:click="unmountAction"
                class="media-hub-modal-picker__button"
            >
                ط·آ¥ط¸â€‍ط·ط›ط·آ§ط·طŒ
            </button>

            <button
                type="button"
                wire:click="callMountedAction"
                class="media-hub-modal-picker__button is-primary"
            >
                ط·ع¾ط·آ£ط¸ئ’ط¸ظ¹ط·آ¯ ط·آ§ط¸â€‍ط·آ§ط·آ®ط·ع¾ط¸ظ¹ط·آ§ط·آ±
            </button>
        </div>
    </div>

    <div class="media-hub-modal-picker__toolbar">
        <label class="media-hub-modal-picker__field">
            <span class="media-hub-modal-picker__label">ط·آ¨ط·آ­ط·آ«</span>
            <input
                type="search"
                wire:model.live.debounce.300ms="mediaPickerSearch"
                placeholder="ط·آ§ط·آ¨ط·آ­ط·آ« ط¸ظ¾ط¸ظ¹ ط¸â€¦ط¸ئ’ط·ع¾ط·آ¨ط·آ© ط·آ§ط¸â€‍ط¸ث†ط·آ³ط·آ§ط·آ¦ط·آ·"
                class="media-hub-modal-picker__input"
            >
        </label>

        <label class="media-hub-modal-picker__field">
            <span class="media-hub-modal-picker__label">ط·آ§ط¸â€‍ط¸â€¦ط·آ¬ط¸â€‍ط·آ¯</span>
            <select wire:model.live="mediaPickerFolderId" class="media-hub-modal-picker__input">
                @foreach ($folders as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
            </select>
        </label>

        @if (count($selectedIds))
            <button
                type="button"
                wire:click="clearMediaPickerSelection"
                class="media-hub-modal-picker__clear"
            >
                ط¸â€¦ط·آ³ط·آ­ ط·آ§ط¸â€‍ط·ع¾ط·آ­ط·آ¯ط¸ظ¹ط·آ¯
            </button>
        @endif
    </div>

    <div class="media-hub-modal-picker__layout">
        <div class="media-hub-modal-picker__browser">
            <div class="media-hub-modal-picker__upload">
                <label class="media-hub-modal-picker__upload-label">
                    <span class="media-hub-modal-picker__upload-title">ط·آ±ط¸ظ¾ط·آ¹ ط·آ¬ط·آ¯ط¸ظ¹ط·آ¯ ط¸â€¦ط¸â€  ط·آ¯ط·آ§ط·آ®ط¸â€‍ ط·آ§ط¸â€‍ط¸â€¦ط¸ئ’ط·ع¾ط·آ¨ط·آ©</span>
                    <span class="media-hub-modal-picker__upload-description">ط·آ§ط·آ±ط¸ظ¾ط·آ¹ ط¸â€¦ط¸â€‍ط¸ظ¾ط¸â€¹ط·آ§ ط·آ¬ط·آ¯ط¸ظ¹ط·آ¯ط¸â€¹ط·آ§ط·إ’ ط¸ث†ط·آ³ط¸ظ¹ط¸عˆط·آ¶ط·آ§ط¸ظ¾ ط·آ¥ط¸â€‍ط¸â€° ط¸â€¦ط¸ئ’ط·ع¾ط·آ¨ط·آ© ط·آ§ط¸â€‍ط¸ث†ط·آ³ط·آ§ط·آ¦ط·آ· ط¸ث†ط¸ظ¹ط¸عˆط·آ­ط·آ¯ط¸â€کط¸عکط·آ¯ ط·ع¾ط¸â€‍ط¸â€ڑط·آ§ط·آ¦ط¸ظ¹ط¸â€¹ط·آ§ ط·آ«ط¸â€¦ ط·ع¾ط·آ¸ط¸â€،ط·آ± ط·آ¨ط¸ظ¹ط·آ§ط¸â€ ط·آ§ط·ع¾ط¸â€، ط¸ظ¾ط¸ظ¹ ط·آ§ط¸â€‍ط¸â€‍ط¸ث†ط·آ­ط·آ© ط·آ§ط¸â€‍ط·آ¬ط·آ§ط¸â€ ط·آ¨ط¸ظ¹ط·آ©.</span>
                </label>

                <input
                    type="file"
                    wire:model.live="mediaPickerUploads"
                    @if ($isMultiplePicker) multiple @endif
                    @if ($accept !== '') accept="{{ $accept }}" @endif
                    class="media-hub-modal-picker__upload-input"
                >

                <div wire:loading wire:target="mediaPickerUploads" class="media-hub-modal-picker__upload-status">
                    ط·آ¬ط·آ§ط·آ±ط¸ع† ط·آ±ط¸ظ¾ط·آ¹ ط·آ§ط¸â€‍ط¸â€¦ط¸â€‍ط¸ظ¾...
                </div>
            </div>

            @if ($assets->isNotEmpty())
                <div class="media-hub-modal-picker__grid">
                    @foreach ($assets as $asset)
                        @php
                            $isSelected = in_array($asset->getKey(), $selectedIds, true);
                            $isActive = $activeAsset?->getKey() === $asset->getKey();
                        @endphp

                        <button
                            type="button"
                            wire:click="toggleMediaPickerSelection({{ $asset->getKey() }})"
                            class="media-hub-modal-picker__item {{ $isSelected ? 'is-selected' : '' }} {{ $isActive ? 'is-active' : '' }}"
                        >
                            <span class="media-hub-modal-picker__thumb">
                                @if ($asset->previewUrl('thumbnail'))
                                    <img src="{{ $asset->previewUrl('thumbnail') }}" alt="{{ $asset->displayTitle('ar') }}">
                                @else
                                    <span class="media-hub-modal-picker__fallback">
                                        @if ($asset->type === 'video')
                                            <x-filament::icon icon="heroicon-o-film" class="fi-icon fi-size-lg" />
                                        @elseif ($asset->type === 'image')
                                            <x-filament::icon icon="heroicon-o-photo" class="fi-icon fi-size-lg" />
                                        @else
                                            <x-filament::icon icon="heroicon-o-document" class="fi-icon fi-size-lg" />
                                        @endif
                                    </span>
                                @endif

                                @if ($isSelected)
                                    <span class="media-hub-modal-picker__selected-badge">ط¸â€¦ط·آ­ط·آ¯ط·آ¯</span>
                                @endif
                            </span>

                            <span class="media-hub-modal-picker__content">
                                <span class="media-hub-modal-picker__name">{{ $asset->displayTitle('ar') }}</span>
                                <span class="media-hub-modal-picker__meta">
                                    <span class="media-hub-modal-picker__badge">{{ strtoupper((string) $asset->extension) }}</span>
                                    <span class="media-hub-modal-picker__badge">{{ match ($asset->type) { 'image' => 'ط·آµط¸ث†ط·آ±ط·آ©', 'video' => 'ط¸ظ¾ط¸ظ¹ط·آ¯ط¸ظ¹ط¸ث†', default => 'ط¸â€¦ط·آ³ط·ع¾ط¸â€ ط·آ¯' } }}</span>
                                    <span class="media-hub-modal-picker__badge">{{ $formatBytes((int) $asset->size) }}</span>
                                </span>
                            </span>
                        </button>
                    @endforeach
                </div>
            @else
                <div class="media-hub-modal-picker__empty">
                    ط¸â€‍ط·آ§ ط·ع¾ط¸ث†ط·آ¬ط·آ¯ ط·آ¹ط¸â€ ط·آ§ط·آµط·آ± ط¸â€¦ط·آ·ط·آ§ط·آ¨ط¸â€ڑط·آ© ط¸â€‍ط¸â€،ط·آ°ط¸â€، ط·آ§ط¸â€‍ط¸ظ¾ط¸â€‍ط·آ§ط·ع¾ط·آ± ط·آ¯ط·آ§ط·آ®ط¸â€‍ ط¸â€¦ط¸ئ’ط·ع¾ط·آ¨ط·آ© ط·آ§ط¸â€‍ط¸ث†ط·آ³ط·آ§ط·آ¦ط·آ·.
                </div>
            @endif
        </div>

        <aside class="media-hub-modal-picker__inspector">
            @if ($activeAsset)
                <div class="media-hub-modal-picker__inspector-preview">
                    @if ($activeAsset->previewUrl('medium'))
                        <img src="{{ $activeAsset->previewUrl('medium') }}" alt="{{ $activeAsset->displayTitle('ar') }}">
                    @else
                        <div class="media-hub-modal-picker__inspector-fallback">
                            @if ($activeAsset->type === 'video')
                                <x-filament::icon icon="heroicon-o-film" class="fi-icon fi-size-xl" />
                            @elseif ($activeAsset->type === 'image')
                                <x-filament::icon icon="heroicon-o-photo" class="fi-icon fi-size-xl" />
                            @else
                                <x-filament::icon icon="heroicon-o-document" class="fi-icon fi-size-xl" />
                            @endif
                        </div>
                    @endif
                </div>

                <div class="media-hub-modal-picker__inspector-fields">
                    <div class="media-hub-modal-picker__field media-hub-modal-picker__field--full">
                        <span class="media-hub-modal-picker__label">ط·آ§ط¸â€‍ط·آ¹ط¸â€ ط¸ث†ط·آ§ط¸â€  ط·آ§ط¸â€‍ط·آ¹ط·آ±ط·آ¨ط¸ظ¹</span>
                        <input type="text" wire:model.live.debounce.300ms="mediaPickerAssetForm.title.ar" class="media-hub-modal-picker__input">
                    </div>

                    <div class="media-hub-modal-picker__field media-hub-modal-picker__field--full">
                        <span class="media-hub-modal-picker__label">ط·آ§ط¸â€‍ط·آ¹ط¸â€ ط¸ث†ط·آ§ط¸â€  ط·آ§ط¸â€‍ط·آ¥ط¸â€ ط·آ¬ط¸â€‍ط¸ظ¹ط·آ²ط¸ظ¹</span>
                        <input type="text" wire:model.live.debounce.300ms="mediaPickerAssetForm.title.en" class="media-hub-modal-picker__input">
                    </div>

                    <div class="media-hub-modal-picker__field media-hub-modal-picker__field--full">
                        <span class="media-hub-modal-picker__label">ط·آ§ط¸â€‍ط¸â€ ط·آµ ط·آ§ط¸â€‍ط·آ¨ط·آ¯ط¸ظ¹ط¸â€‍ ط·آ§ط¸â€‍ط·آ¹ط·آ±ط·آ¨ط¸ظ¹</span>
                        <input type="text" wire:model.live.debounce.300ms="mediaPickerAssetForm.alt_text.ar" class="media-hub-modal-picker__input">
                    </div>

                    <div class="media-hub-modal-picker__field media-hub-modal-picker__field--full">
                        <span class="media-hub-modal-picker__label">ط·آ§ط¸â€‍ط¸â€ ط·آµ ط·آ§ط¸â€‍ط·آ¨ط·آ¯ط¸ظ¹ط¸â€‍ ط·آ§ط¸â€‍ط·آ¥ط¸â€ ط·آ¬ط¸â€‍ط¸ظ¹ط·آ²ط¸ظ¹</span>
                        <input type="text" wire:model.live.debounce.300ms="mediaPickerAssetForm.alt_text.en" class="media-hub-modal-picker__input">
                    </div>

                    <div class="media-hub-modal-picker__field media-hub-modal-picker__field--full">
                        <span class="media-hub-modal-picker__label">ط·آ§ط¸â€‍ط·ع¾ط·آ¹ط¸â€‍ط¸ظ¹ط¸â€ڑ ط·آ§ط¸â€‍ط·آ¹ط·آ±ط·آ¨ط¸ظ¹</span>
                        <input type="text" wire:model.live.debounce.300ms="mediaPickerAssetForm.caption.ar" class="media-hub-modal-picker__input">
                    </div>

                    <div class="media-hub-modal-picker__field media-hub-modal-picker__field--full">
                        <span class="media-hub-modal-picker__label">ط·آ§ط¸â€‍ط·ع¾ط·آ¹ط¸â€‍ط¸ظ¹ط¸â€ڑ ط·آ§ط¸â€‍ط·آ¥ط¸â€ ط·آ¬ط¸â€‍ط¸ظ¹ط·آ²ط¸ظ¹</span>
                        <input type="text" wire:model.live.debounce.300ms="mediaPickerAssetForm.caption.en" class="media-hub-modal-picker__input">
                    </div>

                    <div class="media-hub-modal-picker__field">
                        <span class="media-hub-modal-picker__label">ط·آ§ط¸â€‍ط¸â€¦ط·آ¬ط¸â€‍ط·آ¯</span>
                        <select wire:model.live="mediaPickerAssetForm.folder_id" class="media-hub-modal-picker__input">
                            <option value="">ط·آ¨ط·آ¯ط¸ث†ط¸â€  ط¸â€¦ط·آ¬ط¸â€‍ط·آ¯</option>
                            @foreach ($folders as $value => $label)
                                @if (filled($value))
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <div class="media-hub-modal-picker__field">
                        <span class="media-hub-modal-picker__label">ط·آ§ط¸â€‍ط·آ¸ط¸â€،ط¸ث†ط·آ±</span>
                        <select wire:model.live="mediaPickerAssetForm.visibility" class="media-hub-modal-picker__input">
                            <option value="public">ط·آ¹ط·آ§ط¸â€¦</option>
                            <option value="private">ط·آ®ط·آ§ط·آµ</option>
                        </select>
                    </div>

                    <label class="media-hub-modal-picker__toggle">
                        <input type="checkbox" wire:model.live="mediaPickerAssetForm.is_active">
                        <span>ط¸â€ ط·آ´ط·آ·</span>
                    </label>

                    <div class="media-hub-modal-picker__inspector-actions">
                        <button
                            type="button"
                            wire:click="saveMediaPickerAssetForm"
                            class="media-hub-modal-picker__button is-primary"
                        >
                            ط·آ­ط¸ظ¾ط·آ¸ ط·آ¨ط¸ظ¹ط·آ§ط¸â€ ط·آ§ط·ع¾ ط·آ§ط¸â€‍ط¸â€¦ط¸â€‍ط¸ظ¾
                        </button>
                    </div>
                </div>
            @else
                <div class="media-hub-modal-picker__inspector-empty">
                    ط·آ§ط·آ®ط·ع¾ط·آ± ط¸â€¦ط¸â€‍ط¸ظ¾ط¸â€¹ط·آ§ ط¸â€¦ط¸â€  ط·آ§ط¸â€‍ط·آ´ط·آ¨ط¸ئ’ط·آ© ط·آ£ط¸ث† ط·آ§ط·آ±ط¸ظ¾ط·آ¹ ط¸â€¦ط¸â€‍ط¸ظ¾ط¸â€¹ط·آ§ ط·آ¬ط·آ¯ط¸ظ¹ط·آ¯ط¸â€¹ط·آ§ ط·آ­ط·ع¾ط¸â€° ط·ع¾ط·آ¸ط¸â€،ط·آ± ط·آ¨ط¸ظ¹ط·آ§ط¸â€ ط·آ§ط·ع¾ط¸â€، ط¸â€،ط¸â€ ط·آ§.
                </div>
            @endif
        </aside>
    </div>
</div>

