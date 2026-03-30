@php
    /** @var \App\Models\MediaAsset|null $record */
    $record?->loadMissing('folder', 'usages');
    $media = $record?->source();

    $formatBytes = function (int $bytes): string {
        if ($bytes <= 0) {
            return '0 KB';
        }

        $units = ['B', 'KB', 'MB', 'GB'];
        $power = min((int) floor(log($bytes, 1024)), count($units) - 1);
        $value = $bytes / (1024 ** $power);

        return number_format($value, $power === 0 ? 0 : 1) . ' ' . $units[$power];
    };

    $isImage = str_starts_with((string) ($record?->mime_type ?? ''), 'image/');
    $isVideo = str_starts_with((string) ($record?->mime_type ?? ''), 'video/');
    $fileUrl = $media?->getUrl();
@endphp

@if ($record && $media)
    <div class="media-hub-edit-preview">
        <div class="media-hub-edit-preview__media">
            @if ($isImage)
                <img
                    src="{{ $record->previewUrl('medium') ?: $fileUrl }}"
                    alt="{{ $record->displayTitle('ar') }}"
                    class="media-hub-edit-preview__image"
                />
            @elseif ($isVideo)
                <video class="media-hub-edit-preview__video" controls preload="metadata">
                    <source src="{{ $fileUrl }}" type="{{ $record->mime_type }}">
                </video>
            @else
                <div class="media-hub-edit-preview__document">
                    <div class="media-hub-edit-preview__document-icon">
                        <x-filament::icon icon="heroicon-o-document" class="fi-icon fi-size-2xl" />
                    </div>
                    <div class="media-hub-edit-preview__document-text">ط¸â€‍ط·آ§ ط·ع¾ط¸ث†ط·آ¬ط·آ¯ ط¸â€¦ط·آ¹ط·آ§ط¸ظ¹ط¸â€ ط·آ© ط·آ¨ط·آµط·آ±ط¸ظ¹ط·آ© ط¸â€‍ط¸â€،ط·آ°ط·آ§ ط·آ§ط¸â€‍ط¸â€ ط¸ث†ط·آ¹ط·إ’ ط¸ث†ط¸ظ¹ط¸â€¦ط¸ئ’ط¸â€ ط¸ئ’ ط¸ظ¾ط·ع¾ط·آ­ ط·آ§ط¸â€‍ط¸â€¦ط¸â€‍ط¸ظ¾ ط·آ£ط¸ث† ط·ع¾ط¸â€ ط·آ²ط¸ظ¹ط¸â€‍ط¸â€، ط¸â€¦ط¸â€  ط·آ§ط¸â€‍ط·آ£ط·آ²ط·آ±ط·آ§ط·آ± ط·آ§ط¸â€‍ط·آ¬ط·آ§ط¸â€ ط·آ¨ط¸ظ¹ط·آ©.</div>
                </div>
            @endif
        </div>

        <div class="media-hub-edit-preview__details">
            <div class="media-hub-edit-preview__header">
                <div>
                    <h3 class="media-hub-edit-preview__title">ط·آ§ط¸â€‍ط¸â€¦ط·آ¹ط·آ§ط¸ظ¹ط¸â€ ط·آ© ط·آ§ط¸â€‍ط·آ­ط·آ§ط¸â€‍ط¸ظ¹ط·آ©</h3>
                    <p class="media-hub-edit-preview__subtitle">{{ $record->displayTitle('ar') }}</p>
                </div>

                <div class="media-hub-edit-preview__actions">
                    <a href="{{ $fileUrl }}" target="_blank" rel="noreferrer" class="media-hub-edit-preview__button">
                        ط¸ظ¾ط·ع¾ط·آ­ ط·آ§ط¸â€‍ط¸â€¦ط¸â€‍ط¸ظ¾
                    </a>
                    <a href="{{ $fileUrl }}" download class="media-hub-edit-preview__button is-primary">
                        ط·ع¾ط¸â€ ط·آ²ط¸ظ¹ط¸â€‍
                    </a>
                </div>
            </div>

            <dl class="media-hub-edit-preview__meta">
                <div class="media-hub-edit-preview__meta-item">
                    <dt>ط·آ§ط¸â€‍ط¸â€ ط¸ث†ط·آ¹</dt>
                    <dd>{{ match ($record->type) { 'image' => 'ط·آµط¸ث†ط·آ±ط·آ©', 'video' => 'ط¸ظ¾ط¸ظ¹ط·آ¯ط¸ظ¹ط¸ث†', default => 'ط¸â€¦ط·آ³ط·ع¾ط¸â€ ط·آ¯' } }}</dd>
                </div>
                <div class="media-hub-edit-preview__meta-item">
                    <dt>ط·آ§ط¸â€‍ط·آ§ط¸â€¦ط·ع¾ط·آ¯ط·آ§ط·آ¯</dt>
                    <dd>{{ strtoupper((string) $record->extension) }}</dd>
                </div>
                <div class="media-hub-edit-preview__meta-item">
                    <dt>ط·آ§ط¸â€‍ط·آ­ط·آ¬ط¸â€¦</dt>
                    <dd>{{ $formatBytes((int) $record->size) }}</dd>
                </div>
                <div class="media-hub-edit-preview__meta-item">
                    <dt>ط¸â€ ط¸ث†ط·آ¹ MIME</dt>
                    <dd>{{ $record->mime_type }}</dd>
                </div>
                <div class="media-hub-edit-preview__meta-item">
                    <dt>ط·آ§ط¸â€‍ط¸â€¦ط·آ¬ط¸â€‍ط·آ¯</dt>
                    <dd>{{ $record->folder?->name ?? 'ط·آ¨ط·آ¯ط¸ث†ط¸â€  ط¸â€¦ط·آ¬ط¸â€‍ط·آ¯' }}</dd>
                </div>
                <div class="media-hub-edit-preview__meta-item">
                    <dt>ط·آ¹ط·آ¯ط·آ¯ ط·آ§ط¸â€‍ط·آ§ط·آ³ط·ع¾ط·آ®ط·آ¯ط·آ§ط¸â€¦ط·آ§ط·ع¾</dt>
                    <dd>{{ $record->usages->count() }}</dd>
                </div>
            </dl>
        </div>
    </div>
@endif

