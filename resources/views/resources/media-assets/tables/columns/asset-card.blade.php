@php
    /** @var \App\Models\MediaAsset $record */
    $record = $getRecord();
    $typeLabels = [
        'image' => 'ط·آµط¸ث†ط·آ±ط·آ©',
        'video' => 'ط¸ظ¾ط¸ظ¹ط·آ¯ط¸ظ¹ط¸ث†',
        'document' => 'ط¸â€¦ط·آ³ط·ع¾ط¸â€ ط·آ¯',
    ];
    $typeColors = [
        'image' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'video' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'document' => 'bg-slate-100 text-slate-700 ring-slate-200',
    ];
    $size = \App\Filament\Resources\MediaAssets\Tables\MediaAssetsTable::formatBytes($record->size);
@endphp

<a
    href="{{ \App\Filament\Resources\MediaAssets\MediaAssetResource::getUrl('edit', ['record' => $record], panel: 'admin') }}"
    class="group block h-full overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-primary-300 hover:shadow-lg"
>
    <div class="relative aspect-square overflow-hidden bg-slate-100">
        @if ($record->previewUrl())
            <img
                src="{{ $record->previewUrl('thumbnail') }}"
                alt="{{ $record->displayTitle() }}"
                class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]"
                loading="lazy"
            >
        @else
            <div class="flex h-full items-center justify-center bg-gradient-to-br from-slate-100 via-slate-50 to-slate-200 text-slate-500">
                <div class="text-center">
                    <div class="mx-auto mb-2 flex h-12 w-12 items-center justify-center rounded-2xl bg-white shadow-sm">
                        @if ($record->type === 'video')
                            <x-filament::icon icon="heroicon-o-play-circle" class="h-7 w-7" />
                        @else
                            <x-filament::icon icon="heroicon-o-document-text" class="h-7 w-7" />
                        @endif
                    </div>
                    <p class="text-[11px] font-semibold uppercase tracking-wide">{{ $record->extension ?: 'file' }}</p>
                </div>
            </div>
        @endif

        <div class="absolute inset-x-0 top-0 flex items-start justify-between gap-2 p-3">
            <span class="inline-flex items-center rounded-full bg-black/55 px-2 py-1 text-[10px] font-medium text-white backdrop-blur-sm">
                {{ strtoupper($record->extension ?: '-') }}
            </span>

            <span class="inline-flex items-center rounded-full px-2.5 py-1 text-[10px] font-semibold ring-1 backdrop-blur-sm {{ $typeColors[$record->type] ?? $typeColors['document'] }}">
                {{ $typeLabels[$record->type] ?? 'ط¸â€¦ط¸â€‍ط¸ظ¾' }}
            </span>
        </div>
    </div>

    <div class="space-y-3 p-3">
        <div class="min-w-0">
            <h3 class="truncate text-sm font-semibold text-slate-900">{{ $record->displayTitle() }}</h3>
            <p class="mt-1 truncate text-xs text-slate-500">
                {{ $record->folder?->name ?? 'ط·آ¨ط·آ¯ط¸ث†ط¸â€  ط¸â€¦ط·آ¬ط¸â€‍ط·آ¯' }}
            </p>
        </div>

        <div class="grid grid-cols-2 gap-2 text-[11px] text-slate-600">
            <div class="rounded-xl bg-slate-50 px-2.5 py-2">
                <div class="mb-1 text-[10px] text-slate-400">ط·آ§ط¸â€‍ط·آ­ط·آ¬ط¸â€¦</div>
                <div class="font-semibold text-slate-700">{{ $size }}</div>
            </div>

            <div class="rounded-xl bg-slate-50 px-2.5 py-2">
                <div class="mb-1 text-[10px] text-slate-400">ط·آ§ط¸â€‍ط·آ§ط·آ³ط·ع¾ط·آ®ط·آ¯ط·آ§ط¸â€¦</div>
                <div class="font-semibold text-slate-700">{{ $record->usages_count ?? 0 }}</div>
            </div>
        </div>

        <div class="flex items-center justify-between text-[11px] text-slate-500">
            <span class="{{ $record->is_active ? 'text-emerald-600' : 'text-rose-500' }}">
                {{ $record->is_active ? 'ط¸â€ ط·آ´ط·آ·' : 'ط·ط›ط¸ظ¹ط·آ± ط¸â€ ط·آ´ط·آ·' }}
            </span>
            <span>{{ $record->updated_at?->diffForHumans() }}</span>
        </div>
    </div>
</a>

