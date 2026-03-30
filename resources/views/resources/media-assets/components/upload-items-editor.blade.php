@php
    $items = is_array($get('upload_items')) ? array_values($get('upload_items')) : [];
    $activeIndex = max(0, min((int) ($get('active_upload_index') ?? 0), max(count($items) - 1, 0)));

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

<div class="media-hub-upload-browser">
    <div class="media-hub-upload-browser__header">
        <div>
            <h3 class="media-hub-upload-browser__title">ط·آ§ط·آ®ط·ع¾ط¸ظ¹ط·آ§ط·آ± ط·آ§ط¸â€‍ط¸â€¦ط¸â€‍ط¸ظ¾ ط·آ§ط¸â€‍ط¸â€ ط·آ´ط·آ·</h3>
            <p class="media-hub-upload-browser__description">ط·آ§ط¸â€ ط¸â€ڑط·آ± ط·آ¹ط¸â€‍ط¸â€° ط·آ§ط¸â€‍ط¸â€¦ط¸â€‍ط¸ظ¾ ط·آ§ط¸â€‍ط¸â€¦ط·آ·ط¸â€‍ط¸ث†ط·آ¨ ط¸â€‍ط¸ظ¹ط·ع¾ط¸â€¦ ط·ع¾ط·آ­ط¸â€¦ط¸ظ¹ط¸â€‍ ط·آ¨ط¸ظ¹ط·آ§ط¸â€ ط·آ§ط·ع¾ط¸â€، ط¸â€¦ط·آ¨ط·آ§ط·آ´ط·آ±ط·آ© ط¸ظ¾ط¸ظ¹ ط¸â€ ط¸ظ¾ط·آ³ ط·آ§ط¸â€‍ط¸â€ ط¸â€¦ط¸ث†ط·آ°ط·آ¬ ط·آ¨ط·آ§ط¸â€‍ط·آ£ط·آ³ط¸ظ¾ط¸â€‍.</p>
        </div>

        <div class="media-hub-upload-browser__count">
            {{ count($items) }} ط¸â€¦ط¸â€‍ط¸ظ¾ ط¸â€¦ط·آ±ط¸ظ¾ط¸ث†ط·آ¹
        </div>
    </div>

    <div class="media-hub-upload-browser__list">
        @foreach ($items as $index => $item)
            @php
                $isActive = $activeIndex === $index;
                $originalName = $item['original_name'] ?? data_get($item, 'title.ar') ?? 'ط¸â€¦ط¸â€‍ط¸ظ¾ ط¸â€¦ط·آ±ط¸ظ¾ط¸ث†ط·آ¹';
                $typeLabel = match ($item['type'] ?? 'document') {
                    'image' => 'ط·آµط¸ث†ط·آ±ط·آ©',
                    'video' => 'ط¸ظ¾ط¸ظ¹ط·آ¯ط¸ظ¹ط¸ث†',
                    default => 'ط¸â€¦ط·آ³ط·ع¾ط¸â€ ط·آ¯',
                };
            @endphp

            <button
                type="button"
                wire:click="selectUploadItem({{ $index }})"
                class="media-hub-upload-browser__item {{ $isActive ? 'is-active' : '' }}"
            >
                <span class="media-hub-upload-browser__thumb">
                    @if (($item['preview_url'] ?? null) && (($item['type'] ?? null) === 'image'))
                        <img src="{{ $item['preview_url'] }}" alt="{{ data_get($item, 'title.ar') ?: $originalName }}">
                    @else
                        <span class="media-hub-upload-browser__fallback">
                            @if (($item['type'] ?? null) === 'video')
                                <x-filament::icon icon="heroicon-o-film" class="fi-icon fi-size-md" />
                            @elseif (($item['type'] ?? null) === 'image')
                                <x-filament::icon icon="heroicon-o-photo" class="fi-icon fi-size-md" />
                            @else
                                <x-filament::icon icon="heroicon-o-document" class="fi-icon fi-size-md" />
                            @endif
                        </span>
                    @endif
                </span>

                <span class="media-hub-upload-browser__content">
                    <span class="media-hub-upload-browser__name">
                        {{ data_get($item, 'title.ar') ?: $originalName }}
                    </span>

                    <span class="media-hub-upload-browser__original">
                        {{ $originalName }}
                    </span>

                    <span class="media-hub-upload-browser__meta">
                        <span class="media-hub-upload-browser__badge">{{ strtoupper((string) ($item['extension'] ?? '')) }}</span>
                        <span class="media-hub-upload-browser__badge">{{ $typeLabel }}</span>
                        <span class="media-hub-upload-browser__badge">{{ $formatBytes((int) ($item['size'] ?? 0)) }}</span>
                    </span>
                </span>

                @if ($isActive)
                    <span class="media-hub-upload-browser__active">ط¸â€ ط·آ´ط·آ·</span>
                @endif
            </button>
        @endforeach
    </div>
</div>

