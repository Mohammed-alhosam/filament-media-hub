@php
    use Ministry\FilamentMediaHub\Models\MediaAsset;
    use Ministry\FilamentMediaHub\Support\MediaHub;

    $fieldWrapperView = $getFieldWrapperView();
    $mediaAssetModel = MediaHub::mediaAssetModel();

    $selectedValue = $getState();
    $selectedIds = collect(is_array($selectedValue) ? $selectedValue : [$selectedValue])
        ->filter()
        ->map(fn (mixed $id): int => (int) $id)
        ->unique()
        ->values();

    $assets = $selectedIds->isEmpty()
        ? collect()
        : $mediaAssetModel::query()
            ->whereIn('id', $selectedIds->all())
            ->get()
            ->sortBy(fn (MediaAsset $asset): int => $selectedIds->search($asset->getKey()))
            ->values();

    $uploadField = $getUploadField();
    $pendingUploads = filled($uploadField)
        ? collect(is_array($get($uploadField)) ? $get($uploadField) : [$get($uploadField)])
            ->filter()
            ->count()
        : 0;

    $pickerTypes = $getPickerTypes();
    $typesString = implode(',', $pickerTypes);

    $formatBytes = function (int $bytes): string {
        if ($bytes <= 0) {
            return '0 KB';
        }

        $units = ['B', 'KB', 'MB', 'GB'];
        $power = min((int) floor(log($bytes, 1024)), count($units) - 1);
        $value = $bytes / (1024 ** $power);

        return number_format($value, $power === 0 ? 0 : 1) . ' ' . $units[$power];
    };
@endphp

<x-dynamic-component
    :component="$fieldWrapperView"
    :field="$field"
    label-tag="div"
>
    <div class="media-hub-picker-preview">
        <div class="media-hub-picker-preview__header">
            <div>
                <h3 class="media-hub-picker-preview__title">المكتبة المركزية</h3>
                <p class="media-hub-picker-preview__description">
                    {{ $getPickerLabel() }}:
                    @if ($assets->isNotEmpty())
                        تم اختيار {{ $assets->count() }} {{ $isMultiplePicker() ? 'عناصر' : 'عنصر' }} من المكتبة.
                    @elseif ($pendingUploads > 0)
                        يوجد {{ $pendingUploads }} ملف قيد الإضافة وسيضاف إلى المكتبة عند الحفظ.
                    @else
                        لم يتم اختيار عناصر من المكتبة بعد.
                    @endif
                </p>
            </div>

            <div class="media-hub-picker-preview__actions">
                <button
                    type="button"
                    wire:click="openMediaPicker('{{ $getName() }}', '{{ $getPickerLabel() }}', {{ $isMultiplePicker() ? 'true' : 'false' }}, '{{ $typesString }}')"
                    class="media-hub-picker-preview__button is-primary"
                >
                    اختيار من المكتبة
                </button>

                @if ($assets->isNotEmpty())
                    <button
                        type="button"
                        wire:click="$set('{{ $getStatePath() }}', {{ $isMultiplePicker() ? '[]' : 'null' }})"
                        class="media-hub-picker-preview__button"
                    >
                        مسح الاختيار
                    </button>
                @endif
            </div>
        </div>

        @if ($assets->isNotEmpty())
            <div class="media-hub-picker-preview__list">
                @foreach ($assets as $asset)
                    <div class="media-hub-picker-preview__item">
                        <span class="media-hub-picker-preview__thumb">
                            @if ($asset->previewUrl('thumbnail'))
                                <img src="{{ $asset->previewUrl('thumbnail') }}" alt="{{ $asset->displayTitle('ar') }}">
                            @else
                                <span class="media-hub-picker-preview__fallback">
                                    @if ($asset->type === 'video')
                                        <x-filament::icon icon="heroicon-o-film" class="fi-icon fi-size-md" />
                                    @elseif ($asset->type === 'image')
                                        <x-filament::icon icon="heroicon-o-photo" class="fi-icon fi-size-md" />
                                    @else
                                        <x-filament::icon icon="heroicon-o-document" class="fi-icon fi-size-md" />
                                    @endif
                                </span>
                            @endif
                        </span>

                        <span class="media-hub-picker-preview__content">
                            <span class="media-hub-picker-preview__name">{{ $asset->displayTitle('ar') }}</span>
                            <span class="media-hub-picker-preview__meta">
                                <span class="media-hub-picker-preview__badge">{{ strtoupper((string) $asset->extension) }}</span>
                                <span class="media-hub-picker-preview__badge">{{ match ($asset->type) { 'image' => 'صورة', 'video' => 'فيديو', default => 'مستند' } }}</span>
                                <span class="media-hub-picker-preview__badge">{{ $formatBytes((int) $asset->size) }}</span>
                            </span>
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-dynamic-component>
