<?php

namespace Alhosam\FilamentMediaHub\Filament\Forms\Components\Actions;

use Alhosam\FilamentMediaHub\Models\MediaAsset;
use Alhosam\FilamentMediaHub\Support\MediaHub;
use Filament\Actions\Action;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\RichEditor\EditorCommand;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Support\Enums\Width;
use Illuminate\Support\Collection;

class InsertMediaAssetImageAction
{
    public static function make(): Action
    {
        return Action::make('mediaAssetImage')
            ->label('ط¥ط¯ط±ط§ط¬ طµظˆط±ط© ظ…ظ† ط§ظ„ظ…ظƒطھط¨ط©')
            ->modalHeading('ط¥ط¯ط±ط§ط¬ طµظˆط±ط©')
            ->modalSubmitActionLabel('ط¥ط¯ط±ط§ط¬ ط§ظ„طµظˆط±')
            ->modalWidth(Width::FourExtraLarge)
            ->fillForm(fn (array $arguments): array => [
                'alt' => $arguments['alt'] ?? null,
                'folder_id' => null,
                'search' => null,
                'media_asset_ids' => array_filter([self::extractAssetId($arguments['id'] ?? null)]),
            ])
            ->schema([
                TextInput::make('search')
                    ->label('ط¨ط­ط«')
                    ->placeholder('ط§ط¨ط­ط« ظپظٹ ظ…ظƒطھط¨ط© ط§ظ„طµظˆط±')
                    ->live(debounce: 400),
                Select::make('folder_id')
                    ->label('ط§ظ„ظ…ط¬ظ„ط¯')
                    ->options(fn (): array => ['' => 'ظƒظ„ ط§ظ„ظ…ط¬ظ„ط¯ط§طھ'] + self::folderOptions())
                    ->native(false)
                    ->live(),
                CheckboxList::make('media_asset_ids')
                    ->label('ط§ط®طھط± ط§ظ„طµظˆط± ظ…ظ† ط§ظ„ظ…ظƒطھط¨ط©')
                    ->options(fn (Get $get): array => self::imageOptions(
                        search: $get('search'),
                        folderId: $get('folder_id'),
                    ))
                    ->descriptions(fn (Get $get): array => self::imageDescriptions(
                        search: $get('search'),
                        folderId: $get('folder_id'),
                    ))
                    ->allowHtml()
                    ->columns(3)
                    ->gridDirection('row')
                    ->bulkToggleable()
                    ->live()
                    ->required()
                    ->helperText('ط§ط®طھط± طµظˆط±ط© ظˆط§ط­ط¯ط© ط£ظˆ ط¹ط¯ط© طµظˆط± ظ…ظ† ظ…ظƒطھط¨ط© ط§ظ„ظˆط³ط§ط¦ط· ظ„ط¥ط¯ط±ط§ط¬ظ‡ط§ ط¯ط§ط®ظ„ ط§ظ„ظ…ط­طھظˆظ‰.'),
                TextInput::make('alt')
                    ->label('ط§ظ„ظ†طµ ط§ظ„ط¨ط¯ظٹظ„')
                    ->maxLength(255)
                    ->visible(fn (Get $get): bool => count(array_filter($get('media_asset_ids') ?? [])) === 1)
                    ->helperText('ظٹط·ط¨ظ‚ ط§ظ„ظ†طµ ط§ظ„ط¨ط¯ظٹظ„ ط§ظ„ظ…ط®طµطµ ط¹ظ†ط¯ ط§ط®طھظٹط§ط± طµظˆط±ط© ظˆط§ط­ط¯ط© ظپظ‚ط·.'),
            ])
            ->action(function (array $arguments, array $data, RichEditor $component): void {
                $assets = self::resolveAssets($data['media_asset_ids'] ?? []);

                if ($assets === []) {
                    return;
                }

                if (filled($arguments['src'] ?? null) && count($assets) === 1) {
                    $asset = $assets[0];
                    $imageSrc = self::assetImageUrl($asset);

                    if (blank($imageSrc)) {
                        return;
                    }

                    if (($arguments['editorSelection']['type'] ?? null) !== 'node') {
                        $arguments['editorSelection']['type'] = 'node';
                        $arguments['editorSelection']['anchor']--;

                        unset($arguments['editorSelection']['head']);
                    }

                    $component->runCommands(
                        [
                            EditorCommand::make('updateAttributes', arguments: [
                                'image',
                                [
                                    'id' => 'media-asset:'.$asset->getKey(),
                                    'alt' => filled($data['alt'] ?? null) ? $data['alt'] : self::assetAltText($asset),
                                    'src' => $imageSrc,
                                ],
                            ]),
                        ],
                        editorSelection: $arguments['editorSelection'],
                    );

                    return;
                }

                $component->runCommands(
                    [
                        EditorCommand::make('insertContent', arguments: [
                            collect($assets)
                                ->map(function (MediaAsset $asset) use ($data): ?array {
                                    $imageSrc = self::assetImageUrl($asset);

                                    if (blank($imageSrc)) {
                                        return null;
                                    }

                                    return [
                                        'type' => 'image',
                                        'attrs' => [
                                            'id' => 'media-asset:'.$asset->getKey(),
                                            'alt' => count($data['media_asset_ids'] ?? []) === 1 && filled($data['alt'] ?? null)
                                                ? $data['alt']
                                                : self::assetAltText($asset),
                                            'src' => $imageSrc,
                                        ],
                                    ];
                                })
                                ->filter()
                                ->values()
                                ->all(),
                        ]),
                    ],
                    editorSelection: $arguments['editorSelection'],
                );
            });
    }

    protected static function assetModel(): string
    {
        return MediaHub::mediaAssetModel();
    }

    protected static function folderModel(): string
    {
        return MediaHub::mediaFolderModel();
    }

    /**
     * @return array<int, string>
     */
    protected static function imageOptions(?string $search = null, mixed $folderId = null): array
    {
        return self::imageAssets($search, $folderId)
            ->mapWithKeys(fn (MediaAsset $asset): array => [
                $asset->getKey() => self::imageOptionLabel($asset),
            ])
            ->all();
    }

    /**
     * @return array<int, string>
     */
    protected static function imageDescriptions(?string $search = null, mixed $folderId = null): array
    {
        return self::imageAssets($search, $folderId)
            ->mapWithKeys(fn (MediaAsset $asset): array => [
                $asset->getKey() => self::imageOptionDescription($asset),
            ])
            ->all();
    }

    /**
     * @return array<int, string>
     */
    protected static function folderOptions(): array
    {
        $folderModel = self::folderModel();

        return $folderModel::query()
            ->orderBy('name')
            ->pluck('name', 'id')
            ->all();
    }

    /**
     * @return array<int, MediaAsset>
     */
    protected static function resolveAssets(array $assetIds): array
    {
        $assetIds = collect($assetIds)
            ->filter()
            ->map(fn (mixed $id): int => (int) $id)
            ->unique()
            ->values();

        if ($assetIds->isEmpty()) {
            return [];
        }

        $assetModel = self::assetModel();

        $assets = $assetModel::query()
            ->with('media')
            ->where('is_active', true)
            ->where('type', 'image')
            ->whereIn('id', $assetIds->all())
            ->get()
            ->keyBy('id');

        return $assetIds
            ->map(fn (int $id): ?MediaAsset => $assets->get($id))
            ->filter()
            ->values()
            ->all();
    }

    /**
     * @return Collection<int, MediaAsset>
     */
    protected static function imageAssets(?string $search = null, mixed $folderId = null): Collection
    {
        $assetModel = self::assetModel();

        return $assetModel::query()
            ->where('is_active', true)
            ->where('type', 'image')
            ->when(filled($folderId), fn ($query) => $query->where('folder_id', $folderId))
            ->when(filled($search), function ($query) use ($search): void {
                $query->where(function ($builder) use ($search): void {
                    $builder
                        ->where('slug', 'like', "%{$search}%")
                        ->orWhere('title->ar', 'like', "%{$search}%")
                        ->orWhere('title->en', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('updated_at')
            ->limit(30)
            ->get();
    }

    protected static function imageOptionLabel(MediaAsset $asset): string
    {
        $imageUrl = self::assetImageUrl($asset) ?? $asset->previewUrl('thumbnail') ?? '';
        $title = e($asset->displayTitle('ar'));

        if (filled($imageUrl)) {
            return <<<HTML
<div class="media-hub-editor-library-option">
    <span class="media-hub-editor-library-option__thumb">
        <img src="{$imageUrl}" alt="{$title}">
    </span>
    <span class="media-hub-editor-library-option__title">{$title}</span>
</div>
HTML;
        }

        return <<<HTML
<div class="media-hub-editor-library-option">
    <span class="media-hub-editor-library-option__thumb is-fallback">
        <span class="media-hub-editor-library-option__fallback-icon">طµظˆط±ط©</span>
    </span>
    <span class="media-hub-editor-library-option__title">{$title}</span>
</div>
HTML;
    }

    protected static function imageOptionDescription(MediaAsset $asset): string
    {
        $extension = strtoupper((string) $asset->extension);
        $size = self::formatBytes((int) $asset->size);

        return <<<HTML
<span class="media-hub-editor-library-option__meta">
    <span>{$extension}</span>
    <span>{$size}</span>
</span>
HTML;
    }

    protected static function extractAssetId(mixed $imageId): ?int
    {
        if (! is_string($imageId) || ! str_starts_with($imageId, 'media-asset:')) {
            return null;
        }

        $assetId = (int) str($imageId)->after('media-asset:')->toString();

        return $assetId > 0 ? $assetId : null;
    }

    protected static function assetAltText(MediaAsset $asset): string
    {
        $alt = $asset->getTranslation('alt_text', app()->getLocale(), false)
            ?? $asset->getTranslation('alt_text', 'ar', false)
            ?? $asset->getTranslation('alt_text', 'en', false);

        return filled($alt) ? $alt : $asset->displayTitle();
    }

    protected static function assetImageUrl(MediaAsset $asset): ?string
    {
        return $asset->previewUrl('medium')
            ?? $asset->previewUrl('thumbnail')
            ?? $asset->previewUrl('large')
            ?? $asset->source()?->getUrl();
    }

    protected static function formatBytes(int $bytes): string
    {
        if ($bytes <= 0) {
            return '0 KB';
        }

        $units = ['B', 'KB', 'MB', 'GB'];
        $power = min((int) floor(log($bytes, 1024)), count($units) - 1);
        $value = $bytes / (1024 ** $power);

        return number_format($value, $power === 0 ? 0 : 1).' '.$units[$power];
    }
}
