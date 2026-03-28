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
            <span>{{ $isMultiplePicker ? 'اختيار متعدد' : 'اختيار مفرد' }}</span>
            <span>{{ count($selectedIds) }} محدد</span>
        </div>

        <div class="media-hub-modal-picker__sticky-buttons">
            <button
                type="button"
                wire:click="unmountAction"
                class="media-hub-modal-picker__button"
            >
                إلغاء
            </button>

            <button
                type="button"
                wire:click="callMountedAction"
                class="media-hub-modal-picker__button is-primary"
            >
                تأكيد الاختيار
            </button>
        </div>
    </div>

    <div class="media-hub-modal-picker__toolbar">
        <label class="media-hub-modal-picker__field">
            <span class="media-hub-modal-picker__label">بحث</span>
            <input
                type="search"
                wire:model.live.debounce.300ms="mediaPickerSearch"
                placeholder="ابحث في مكتبة الوسائط"
                class="media-hub-modal-picker__input"
            >
        </label>

        <label class="media-hub-modal-picker__field">
            <span class="media-hub-modal-picker__label">المجلد</span>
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
                مسح التحديد
            </button>
        @endif
    </div>

    <div class="media-hub-modal-picker__layout">
        <div class="media-hub-modal-picker__browser">
            <div class="media-hub-modal-picker__upload">
                <label class="media-hub-modal-picker__upload-label">
                    <span class="media-hub-modal-picker__upload-title">رفع جديد من داخل المكتبة</span>
                    <span class="media-hub-modal-picker__upload-description">ارفع ملفًا جديدًا، وسيُضاف إلى مكتبة الوسائط ويُحدَّد تلقائيًا ثم تظهر بياناته في اللوحة الجانبية.</span>
                </label>

                <input
                    type="file"
                    wire:model.live="mediaPickerUploads"
                    @if ($isMultiplePicker) multiple @endif
                    @if ($accept !== '') accept="{{ $accept }}" @endif
                    class="media-hub-modal-picker__upload-input"
                >

                <div wire:loading wire:target="mediaPickerUploads" class="media-hub-modal-picker__upload-status">
                    جارٍ رفع الملف...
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
                                    <span class="media-hub-modal-picker__selected-badge">محدد</span>
                                @endif
                            </span>

                            <span class="media-hub-modal-picker__content">
                                <span class="media-hub-modal-picker__name">{{ $asset->displayTitle('ar') }}</span>
                                <span class="media-hub-modal-picker__meta">
                                    <span class="media-hub-modal-picker__badge">{{ strtoupper((string) $asset->extension) }}</span>
                                    <span class="media-hub-modal-picker__badge">{{ match ($asset->type) { 'image' => 'صورة', 'video' => 'فيديو', default => 'مستند' } }}</span>
                                    <span class="media-hub-modal-picker__badge">{{ $formatBytes((int) $asset->size) }}</span>
                                </span>
                            </span>
                        </button>
                    @endforeach
                </div>
            @else
                <div class="media-hub-modal-picker__empty">
                    لا توجد عناصر مطابقة لهذه الفلاتر داخل مكتبة الوسائط.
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
                        <span class="media-hub-modal-picker__label">العنوان العربي</span>
                        <input type="text" wire:model.live.debounce.300ms="mediaPickerAssetForm.title.ar" class="media-hub-modal-picker__input">
                    </div>

                    <div class="media-hub-modal-picker__field media-hub-modal-picker__field--full">
                        <span class="media-hub-modal-picker__label">العنوان الإنجليزي</span>
                        <input type="text" wire:model.live.debounce.300ms="mediaPickerAssetForm.title.en" class="media-hub-modal-picker__input">
                    </div>

                    <div class="media-hub-modal-picker__field media-hub-modal-picker__field--full">
                        <span class="media-hub-modal-picker__label">النص البديل العربي</span>
                        <input type="text" wire:model.live.debounce.300ms="mediaPickerAssetForm.alt_text.ar" class="media-hub-modal-picker__input">
                    </div>

                    <div class="media-hub-modal-picker__field media-hub-modal-picker__field--full">
                        <span class="media-hub-modal-picker__label">النص البديل الإنجليزي</span>
                        <input type="text" wire:model.live.debounce.300ms="mediaPickerAssetForm.alt_text.en" class="media-hub-modal-picker__input">
                    </div>

                    <div class="media-hub-modal-picker__field media-hub-modal-picker__field--full">
                        <span class="media-hub-modal-picker__label">التعليق العربي</span>
                        <input type="text" wire:model.live.debounce.300ms="mediaPickerAssetForm.caption.ar" class="media-hub-modal-picker__input">
                    </div>

                    <div class="media-hub-modal-picker__field media-hub-modal-picker__field--full">
                        <span class="media-hub-modal-picker__label">التعليق الإنجليزي</span>
                        <input type="text" wire:model.live.debounce.300ms="mediaPickerAssetForm.caption.en" class="media-hub-modal-picker__input">
                    </div>

                    <div class="media-hub-modal-picker__field">
                        <span class="media-hub-modal-picker__label">المجلد</span>
                        <select wire:model.live="mediaPickerAssetForm.folder_id" class="media-hub-modal-picker__input">
                            <option value="">بدون مجلد</option>
                            @foreach ($folders as $value => $label)
                                @if (filled($value))
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <div class="media-hub-modal-picker__field">
                        <span class="media-hub-modal-picker__label">الظهور</span>
                        <select wire:model.live="mediaPickerAssetForm.visibility" class="media-hub-modal-picker__input">
                            <option value="public">عام</option>
                            <option value="private">خاص</option>
                        </select>
                    </div>

                    <label class="media-hub-modal-picker__toggle">
                        <input type="checkbox" wire:model.live="mediaPickerAssetForm.is_active">
                        <span>نشط</span>
                    </label>

                    <div class="media-hub-modal-picker__inspector-actions">
                        <button
                            type="button"
                            wire:click="saveMediaPickerAssetForm"
                            class="media-hub-modal-picker__button is-primary"
                        >
                            حفظ بيانات الملف
                        </button>
                    </div>
                </div>
            @else
                <div class="media-hub-modal-picker__inspector-empty">
                    اختر ملفًا من الشبكة أو ارفع ملفًا جديدًا حتى تظهر بياناته هنا.
                </div>
            @endif
        </aside>
    </div>
</div>

