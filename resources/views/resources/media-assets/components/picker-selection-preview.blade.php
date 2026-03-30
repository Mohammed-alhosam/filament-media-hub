@php
    use Alhosam\FilamentMediaHub\Models\MediaAsset;
    use Alhosam\FilamentMediaHub\Support\MediaHub;

    $mediaAssetModel = MediaHub::mediaAssetModel();

    $selectedValue = $get($assetField);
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

    $pendingUploads = filled($uploadField)
        ? collect(is_array($get($uploadField)) ? $get($uploadField) : [$get($uploadField)])
            ->filter()
            ->count()
        : 0;

    $typesString = implode(',', $pickerTypes ?? []);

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

<div class="media-hub-picker-preview">
    <div class="media-hub-picker-preview__header">
        <div>
            <h3 class="media-hub-picker-preview__title">ط·آ§ط¸â€‍ط¸â€¦ط¸ئ’ط·ع¾ط·آ¨ط·آ© ط·آ§ط¸â€‍ط¸â€¦ط·آ±ط¸ئ’ط·آ²ط¸ظ¹ط·آ©</h3>
            <p class="media-hub-picker-preview__description">
                {{ $pickerLabel }}:
                @if ($assets->isNotEmpty())
                    ط·ع¾ط¸â€¦ ط·آ§ط·آ®ط·ع¾ط¸ظ¹ط·آ§ط·آ± {{ $assets->count() }} {{ $isMultiplePicker ? 'ط·آ¹ط¸â€ ط·آµط·آ±ط¸â€¹ط·آ§' : 'ط·آ¹ط¸â€ ط·آµط·آ±' }} ط¸â€¦ط¸â€  ط·آ§ط¸â€‍ط¸â€¦ط¸ئ’ط·ع¾ط·آ¨ط·آ©.
                @elseif ($pendingUploads > 0)
                    ط¸ظ¹ط¸ث†ط·آ¬ط·آ¯ {{ $pendingUploads }} ط¸â€¦ط¸â€‍ط¸ظ¾ {{ $pendingUploads > 1 ? 'ط·آ¬ط·آ¯ط¸ظ¹ط·آ¯' : 'ط·آ¬ط·آ¯ط¸ظ¹ط·آ¯' }} ط¸ث†ط·آ³ط¸ظ¹ط¸عˆط·آ¶ط·آ§ط¸ظ¾ ط·آ¥ط¸â€‍ط¸â€° ط·آ§ط¸â€‍ط¸â€¦ط¸ئ’ط·ع¾ط·آ¨ط·آ© ط·آ¹ط¸â€ ط·آ¯ ط·آ§ط¸â€‍ط·آ­ط¸ظ¾ط·آ¸.
                @else
                    ط¸â€‍ط¸â€¦ ط¸ظ¹ط·ع¾ط¸â€¦ ط·آ§ط·آ®ط·ع¾ط¸ظ¹ط·آ§ط·آ± ط·آ¹ط¸â€ ط·آ§ط·آµط·آ± ط¸â€¦ط¸â€  ط·آ§ط¸â€‍ط¸â€¦ط¸ئ’ط·ع¾ط·آ¨ط·آ© ط·آ¨ط·آ¹ط·آ¯.
                @endif
            </p>
        </div>

        <div class="media-hub-picker-preview__actions">
            <button
                type="button"
                wire:click="openMediaPicker('{{ $assetField }}', '{{ $pickerLabel }}', {{ $isMultiplePicker ? 'true' : 'false' }}, '{{ $typesString }}')"
                class="media-hub-picker-preview__button is-primary"
            >
                ط·آ§ط·آ®ط·ع¾ط¸ظ¹ط·آ§ط·آ± ط¸â€¦ط¸â€  ط·آ§ط¸â€‍ط¸â€¦ط¸ئ’ط·ع¾ط·آ¨ط·آ©
            </button>

            @if ($assets->isNotEmpty())
                <button
                    type="button"
                    wire:click="$set('data.{{ $assetField }}', {{ $isMultiplePicker ? '[]' : 'null' }})"
                    class="media-hub-picker-preview__button"
                >
                    ط¸â€¦ط·آ³ط·آ­ ط·آ§ط¸â€‍ط·آ§ط·آ®ط·ع¾ط¸ظ¹ط·آ§ط·آ±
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
                            <span class="media-hub-picker-preview__badge">{{ match ($asset->type) { 'image' => 'ط·آµط¸ث†ط·آ±ط·آ©', 'video' => 'ط¸ظ¾ط¸ظ¹ط·آ¯ط¸ظ¹ط¸ث†', default => 'ط¸â€¦ط·آ³ط·ع¾ط¸â€ ط·آ¯' } }}</span>
                            <span class="media-hub-picker-preview__badge">{{ $formatBytes((int) $asset->size) }}</span>
                        </span>
                    </span>
                </div>
            @endforeach
        </div>
    @endif
</div>


