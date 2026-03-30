<?php

namespace Alhosam\FilamentMediaHub\Filament\Concerns;

use Alhosam\FilamentMediaHub\Models\MediaAsset;
use Alhosam\FilamentMediaHub\Services\MediaAssetService;
use Alhosam\FilamentMediaHub\Support\MediaHub;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Width;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

trait InteractsWithMediaAssets
{
    use WithFileUploads;

    public array $mediaAssetFormState = [];

    public ?string $activeMediaPickerField = null;

    public string $activeMediaPickerLabel = '';

    public bool $activeMediaPickerMultiple = false;

    /** @var array<int, string> */
    public array $activeMediaPickerTypes = [];

    /** @var array<int, int> */
    public array $mediaPickerSelectedIds = [];

    public string $mediaPickerSearch = '';

    public ?int $mediaPickerFolderId = null;

    /**
     * @var array<int, TemporaryUploadedFile|UploadedFile>
     */
    public array $mediaPickerUploads = [];

    public ?int $activeMediaPickerAssetId = null;

    /**
     * @var array<string, mixed>
     */
    public array $mediaPickerAssetForm = [];

    abstract protected function getRecord(): ?Model;

    protected function mediaAssetContexts(): array
    {
        return [
            'featured' => [
                'field' => 'featured_media_asset_id',
                'upload_field' => 'new_featured_media_asset',
                'multiple' => false,
            ],
            'gallery' => [
                'field' => 'gallery_media_asset_ids',
                'upload_field' => 'new_gallery_media_assets',
                'multiple' => true,
            ],
            'documents' => [
                'field' => 'document_media_asset_ids',
                'upload_field' => 'new_document_media_assets',
                'multiple' => true,
            ],
        ];
    }

    protected function captureMediaAssetFormState(array $data): array
    {
        $this->mediaAssetFormState = [
            ...$data,
            ...collect($this->mediaAssetContexts())
                ->flatMap(fn (array $context): array => [
                    $context['field'] => $this->data[$context['field']] ?? null,
                    $context['upload_field'] => $this->data[$context['upload_field']] ?? null,
                ])
                ->all(),
        ];

        foreach ($this->mediaAssetContexts() as $context) {
            unset($data[$context['field']], $data[$context['upload_field']]);
        }

        return $data;
    }

    protected function mediaAssetFillData(Model $record): array
    {
        $record->loadMissing('mediaAssetUsages.asset.media');

        $data = [];

        foreach ($this->mediaAssetContexts() as $contextName => $context) {
            $ids = $record->getMediaAssetsForContext($contextName)->pluck('id')->all();

            $data[$context['field']] = $context['multiple'] ? $ids : ($ids[0] ?? null);
            $data[$context['upload_field']] = $context['multiple'] ? [] : null;
        }

        return $data;
    }

    protected function syncMediaAssets(Model $record): void
    {
        $service = app(MediaAssetService::class);

        foreach ($this->mediaAssetContexts() as $contextName => $context) {
            $existingIds = $this->normalizeIds(
                $this->mediaAssetFormState[$context['field']]
                    ?? $this->data[$context['field']]
                    ?? null,
                $context['multiple'],
            );
            $uploads = $this->normalizeUploads(
                $this->mediaAssetFormState[$context['upload_field']]
                    ?? $this->data[$context['upload_field']]
                    ?? null,
            );

            $service->syncContext($record, $contextName, $existingIds, $uploads);
        }
    }

    protected function mediaPickerAction(): Action
    {
        return Action::make('mediaPicker')
            ->modalHeading(fn (): string => $this->activeMediaPickerLabel !== '' ? "ط§ط®طھظٹط§ط± {$this->activeMediaPickerLabel}" : 'ط§ط®طھظٹط§ط± ظ…ظ† ظ…ظƒطھط¨ط© ط§ظ„ظˆط³ط§ط¦ط·')
            ->modalDescription('ط§ط®طھط± ط£طµظ„ظ‹ط§ ظ…ظ† ظ…ظƒطھط¨ط© ط§ظ„ظˆط³ط§ط¦ط· ط£ظˆ ط§ط±ظپط¹ ظ…ظ„ظپظ‹ط§ ط¬ط¯ظٹط¯ظ‹ط§طŒ ط«ظ… ط­ط¯ظ‘ط« ط¨ظٹط§ظ†ط§طھظ‡ ظ…ظ† ظ†ظپط³ ط§ظ„ظ†ط§ظپط°ط© ظ‚ط¨ظ„ ط§ظ„طھط£ظƒظٹط¯.')
            ->modalSubmitActionLabel('طھط£ظƒظٹط¯ ط§ظ„ط§ط®طھظٹط§ط±')
            ->modalSubmitAction(false)
            ->modalCancelAction(false)
            ->modalWidth(Width::SevenExtraLarge)
            ->extraAttributes(['style' => 'display: none'])
            ->modalContent(fn () => view('filament-media-hub::resources.media-assets.components.modal-picker', [
                'assets' => $this->getMediaPickerAssets(),
                'folders' => $this->getMediaPickerFolders(),
                'selectedIds' => $this->mediaPickerSelectedIds,
                'pickerLabel' => $this->activeMediaPickerLabel,
                'isMultiplePicker' => $this->activeMediaPickerMultiple,
                'pickerTypes' => $this->activeMediaPickerTypes,
                'pickerAcceptedMimeTypes' => $this->getMediaPickerAcceptedMimeTypes(),
                'activeAsset' => $this->getActiveMediaPickerAsset(),
                'assetForm' => $this->mediaPickerAssetForm,
            ]))
            ->action(function (): void {
                if (! $this->activeMediaPickerField) {
                    return;
                }

                $this->persistActiveMediaPickerAssetForm();

                $selectedIds = collect($this->mediaPickerSelectedIds)
                    ->filter()
                    ->map(fn (mixed $id): int => (int) $id)
                    ->unique()
                    ->values()
                    ->all();

                if ($this->activeMediaPickerMultiple) {
                    $this->data[$this->activeMediaPickerField] = $selectedIds;
                    $this->mediaAssetFormState[$this->activeMediaPickerField] = $selectedIds;
                } else {
                    $this->data[$this->activeMediaPickerField] = $selectedIds[0] ?? null;
                    $this->mediaAssetFormState[$this->activeMediaPickerField] = $selectedIds[0] ?? null;
                }

                $this->mediaPickerUploads = [];

                Notification::make()
                    ->success()
                    ->title('طھظ… طھط­ط¯ظٹط« ط§ط®طھظٹط§ط± ط§ظ„ظˆط³ط§ط¦ط·')
                    ->send();
            });
    }

    public function openMediaPicker(
        string $field,
        string $label = 'ط§ظ„ظˆط³ط§ط¦ط·',
        bool $multiple = false,
        string $types = 'image',
    ): void {
        $this->activeMediaPickerField = $field;
        $this->activeMediaPickerLabel = $label;
        $this->activeMediaPickerMultiple = $multiple;
        $this->activeMediaPickerTypes = collect(explode(',', $types))
            ->map(fn (string $type): string => trim($type))
            ->filter()
            ->values()
            ->all();

        $this->mediaPickerSearch = '';
        $this->mediaPickerFolderId = null;
        $this->mediaPickerUploads = [];
        $this->mediaPickerSelectedIds = $this->normalizeIds(
            $this->data[$field] ?? null,
            $multiple,
        );

        $this->selectMediaPickerAsset($this->mediaPickerSelectedIds[0] ?? null, persistCurrent: false);

        $this->mountAction('mediaPicker');
    }

    public function toggleMediaPickerSelection(int $assetId): void
    {
        if ($this->activeMediaPickerMultiple) {
            if (in_array($assetId, $this->mediaPickerSelectedIds, true)) {
                $this->mediaPickerSelectedIds = array_values(array_diff($this->mediaPickerSelectedIds, [$assetId]));

                if ($this->activeMediaPickerAssetId === $assetId) {
                    $this->selectMediaPickerAsset($this->mediaPickerSelectedIds[0] ?? null, persistCurrent: false);
                }

                return;
            }

            $this->mediaPickerSelectedIds[] = $assetId;
            $this->mediaPickerSelectedIds = array_values(array_unique($this->mediaPickerSelectedIds));
            $this->selectMediaPickerAsset($assetId);

            return;
        }

        $this->mediaPickerSelectedIds = $this->mediaPickerSelectedIds === [$assetId] ? [] : [$assetId];

        if ($this->mediaPickerSelectedIds === []) {
            $this->selectMediaPickerAsset(null, persistCurrent: false);

            return;
        }

        $this->selectMediaPickerAsset($assetId);
    }

    public function selectMediaPickerAsset(?int $assetId, bool $persistCurrent = true): void
    {
        if ($persistCurrent) {
            $this->persistActiveMediaPickerAssetForm();
        }

        $this->activeMediaPickerAssetId = $assetId;
        $this->mediaPickerAssetForm = [];

        if (! $assetId) {
            return;
        }

        $asset = $this->mediaAssetModel()::query()->find($assetId);

        if (! $asset) {
            return;
        }

        $this->mediaPickerAssetForm = [
            'title' => [
                'ar' => $asset->getTranslation('title', 'ar', false),
                'en' => $asset->getTranslation('title', 'en', false),
            ],
            'alt_text' => [
                'ar' => $asset->getTranslation('alt_text', 'ar', false),
                'en' => $asset->getTranslation('alt_text', 'en', false),
            ],
            'caption' => [
                'ar' => $asset->getTranslation('caption', 'ar', false),
                'en' => $asset->getTranslation('caption', 'en', false),
            ],
            'folder_id' => $asset->folder_id,
            'visibility' => $asset->visibility,
            'is_active' => (bool) $asset->is_active,
        ];
    }

    public function saveMediaPickerAssetForm(): void
    {
        $asset = $this->getActiveMediaPickerAsset();

        if (! $asset) {
            return;
        }

        $this->persistActiveMediaPickerAssetForm();

        Notification::make()
            ->success()
            ->title('طھظ… ط­ظپط¸ ط¨ظٹط§ظ†ط§طھ ط§ظ„ظ…ظ„ظپ')
            ->send();
    }

    public function clearMediaPickerSelection(): void
    {
        $this->mediaPickerSelectedIds = [];
        $this->selectMediaPickerAsset(null, persistCurrent: false);
    }

    public function updatedMediaPickerUploads(): void
    {
        $uploads = $this->normalizeUploads($this->mediaPickerUploads);

        if ($uploads === []) {
            return;
        }

        $service = app(MediaAssetService::class);
        $selectedIds = collect($this->mediaPickerSelectedIds);
        $createdCount = 0;
        $lastCreatedAssetId = null;

        foreach ($uploads as $upload) {
            $type = $this->inferMediaPickerUploadType($upload);

            if (! $this->isAllowedMediaPickerType($type)) {
                continue;
            }

            $asset = $service->createFromUploadedFile($upload, [
                'folder_id' => $this->mediaPickerFolderId,
            ]);

            if ($this->activeMediaPickerMultiple) {
                $selectedIds->push($asset->getKey());
            } else {
                $selectedIds = collect([$asset->getKey()]);
            }

            $lastCreatedAssetId = $asset->getKey();
            $createdCount++;
        }

        $this->mediaPickerSelectedIds = $selectedIds
            ->filter()
            ->map(fn (mixed $id): int => (int) $id)
            ->unique()
            ->values()
            ->all();

        $this->mediaPickerUploads = [];

        if ($lastCreatedAssetId) {
            $this->selectMediaPickerAsset($lastCreatedAssetId, persistCurrent: false);
        }

        if ($createdCount > 0) {
            Notification::make()
                ->success()
                ->title($createdCount === 1 ? 'طھظ… ط±ظپط¹ ظ…ظ„ظپ ط¬ط¯ظٹط¯ ط¥ظ„ظ‰ ط§ظ„ظ…ظƒطھط¨ط©' : "طھظ… ط±ظپط¹ {$createdCount} ظ…ظ„ظپط§طھ ط¥ظ„ظ‰ ط§ظ„ظ…ظƒطھط¨ط©")
                ->body('ظٹظ…ظƒظ†ظƒ ط§ظ„ط¢ظ† طھط¹ط¯ظٹظ„ ط¨ظٹط§ظ†ط§طھ ط§ظ„ظ…ظ„ظپ ط§ظ„ظ…ط­ط¯ط¯ ظ…ظ† ط§ظ„ظ„ظˆط­ط© ط§ظ„ط¬ط§ظ†ط¨ظٹط© ظ‚ط¨ظ„ طھط£ظƒظٹط¯ ط§ظ„ط§ط®طھظٹط§ط±.')
                ->send();

            return;
        }

        Notification::make()
            ->danger()
            ->title('طھط¹ط°ط± ط¥ط¶ط§ظپط© ط§ظ„ظ…ظ„ظپط§طھ ط§ظ„ظ…ط±ظپظˆط¹ط©')
            ->body('ظ†ظˆط¹ ط§ظ„ظ…ظ„ظپط§طھ ط§ظ„ظ…ط±ظپظˆط¹ط© ظ„ط§ ظٹط·ط§ط¨ظ‚ ظ†ظˆط¹ ط§ظ„ظˆط³ط§ط¦ط· ط§ظ„ظ…ط·ظ„ظˆط¨ ظ„ظ‡ط°ط§ ط§ظ„ط­ظ‚ظ„.')
            ->send();
    }

    /**
     * @return Collection<int, MediaAsset>
     */
    public function getMediaPickerAssets(): Collection
    {
        return $this->mediaAssetModel()::query()
            ->where('is_active', true)
            ->when(
                $this->activeMediaPickerTypes !== [],
                fn ($query) => $query->whereIn('type', $this->activeMediaPickerTypes),
            )
            ->when(
                filled($this->mediaPickerFolderId),
                fn ($query) => $query->where('folder_id', $this->mediaPickerFolderId),
            )
            ->when(
                filled($this->mediaPickerSearch),
                function ($query): void {
                    $search = $this->mediaPickerSearch;

                    $query->where(function ($nestedQuery) use ($search): void {
                        $nestedQuery
                            ->where('slug', 'like', "%{$search}%")
                            ->orWhere('title->ar', 'like', "%{$search}%")
                            ->orWhere('title->en', 'like', "%{$search}%");
                    });
                },
            )
            ->orderByDesc('updated_at')
            ->limit(36)
            ->get();
    }

    /**
     * @return array<int|string, string>
     */
    public function getMediaPickerFolders(): array
    {
        return ['' => 'ظƒظ„ ط§ظ„ظ…ط¬ظ„ط¯ط§طھ'] + $this->mediaFolderModel()::query()
            ->orderBy('name')
            ->pluck('name', 'id')
            ->all();
    }

    /**
     * @return array<int, string>
     */
    public function getMediaPickerAcceptedMimeTypes(): array
    {
        if ($this->activeMediaPickerTypes === []) {
            return ['image/*', 'video/*', '.pdf', '.doc', '.docx', '.xls', '.xlsx', '.ppt', '.pptx', '.txt'];
        }

        return collect($this->activeMediaPickerTypes)
            ->flatMap(function (string $type): array {
                return match ($type) {
                    'image' => ['image/*'],
                    'video' => ['video/mp4', 'video/webm'],
                    'document' => ['.pdf', '.doc', '.docx', '.xls', '.xlsx', '.ppt', '.pptx', '.txt'],
                    default => [],
                };
            })
            ->unique()
            ->values()
            ->all();
    }

    protected function getActiveMediaPickerAsset(): ?MediaAsset
    {
        if (! $this->activeMediaPickerAssetId) {
            return null;
        }

        return $this->mediaAssetModel()::query()->find($this->activeMediaPickerAssetId);
    }

    protected function persistActiveMediaPickerAssetForm(): void
    {
        $asset = $this->getActiveMediaPickerAsset();

        if (! $asset || $this->mediaPickerAssetForm === []) {
            return;
        }

        $validated = Validator::make($this->mediaPickerAssetForm, [
            'title.ar' => ['nullable', 'string', 'max:255'],
            'title.en' => ['nullable', 'string', 'max:255'],
            'alt_text.ar' => ['nullable', 'string', 'max:255'],
            'alt_text.en' => ['nullable', 'string', 'max:255'],
            'caption.ar' => ['nullable', 'string', 'max:255'],
            'caption.en' => ['nullable', 'string', 'max:255'],
            'folder_id' => ['nullable', 'integer', 'exists:media_folders,id'],
            'visibility' => ['required', 'in:public,private'],
            'is_active' => ['boolean'],
        ])->validate();

        $asset->update([
            'title' => [
                'ar' => data_get($validated, 'title.ar'),
                'en' => data_get($validated, 'title.en'),
            ],
            'alt_text' => [
                'ar' => data_get($validated, 'alt_text.ar'),
                'en' => data_get($validated, 'alt_text.en'),
            ],
            'caption' => [
                'ar' => data_get($validated, 'caption.ar'),
                'en' => data_get($validated, 'caption.en'),
            ],
            'folder_id' => data_get($validated, 'folder_id'),
            'visibility' => data_get($validated, 'visibility', 'public'),
            'is_active' => (bool) data_get($validated, 'is_active', true),
        ]);
    }

    protected function normalizeIds(mixed $value, bool $multiple): array
    {
        if ($multiple) {
            return collect(is_array($value) ? $value : [])
                ->filter()
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->values()
                ->all();
        }

        return filled($value) ? [(int) $value] : [];
    }

    /**
     * @return array<int, UploadedFile>
     */
    protected function normalizeUploads(mixed $value): array
    {
        $uploads = is_array($value) ? $value : [$value];

        return collect($uploads)
            ->filter(fn ($file) => $file instanceof TemporaryUploadedFile || $file instanceof UploadedFile)
            ->values()
            ->all();
    }

    protected function inferMediaPickerUploadType(UploadedFile $file): string
    {
        return match (true) {
            str_starts_with((string) $file->getMimeType(), 'image/') => 'image',
            str_starts_with((string) $file->getMimeType(), 'video/') => 'video',
            default => 'document',
        };
    }

    protected function isAllowedMediaPickerType(string $type): bool
    {
        if ($this->activeMediaPickerTypes === []) {
            return true;
        }

        return in_array($type, $this->activeMediaPickerTypes, true);
    }

    protected function mediaAssetModel(): string
    {
        return MediaHub::mediaAssetModel();
    }

    protected function mediaFolderModel(): string
    {
        return MediaHub::mediaFolderModel();
    }
}
