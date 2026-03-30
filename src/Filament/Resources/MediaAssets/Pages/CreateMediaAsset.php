<?php

namespace Alhosam\FilamentMediaHub\Filament\Resources\MediaAssets\Pages;

use Alhosam\FilamentMediaHub\Filament\Resources\MediaAssets\MediaAssetResource;
use Alhosam\FilamentMediaHub\Models\MediaAsset;
use Alhosam\FilamentMediaHub\Services\MediaAssetService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class CreateMediaAsset extends CreateRecord
{
    protected static string $resource = MediaAssetResource::class;

    protected int $createdAssetsCount = 0;

    public function selectUploadItem(int $index): void
    {
        $this->storeCurrentUploadItemDraft();

        $items = array_values(is_array($this->data['upload_items'] ?? null) ? $this->data['upload_items'] : []);

        if (! isset($items[$index])) {
            return;
        }

        $this->data['active_upload_index'] = $index;
        $this->fillFormFromUploadItem($items[$index]);
    }

    public function updatedData(mixed $value, string $key): void
    {
        if (str_starts_with($key, 'upload_items.') || str_starts_with($key, 'asset_files')) {
            return;
        }

        $editablePrefixes = ['title.', 'alt_text.', 'caption.', 'description.', 'credit.', 'mime_type', 'extension'];

        foreach ($editablePrefixes as $prefix) {
            if (str_starts_with($key, $prefix) || $key === rtrim($prefix, '.')) {
                $this->storeCurrentUploadItemDraft();

                return;
            }
        }
    }

    protected function handleRecordCreation(array $data): Model
    {
        $this->storeCurrentUploadItemDraft();

        $files = $this->normalizeUploadedFiles($data['asset_files'] ?? []);
        $uploadItems = is_array($data['upload_items'] ?? null) ? array_values($data['upload_items']) : [];

        if ($files === []) {
            throw new \RuntimeException('ظٹط¬ط¨ ط§ط®طھظٹط§ط± ظ…ظ„ظپ ظˆط³ط§ط¦ط· ظˆط§ط­ط¯ ط¹ظ„ظ‰ ط§ظ„ط£ظ‚ظ„ ظ‚ط¨ظ„ ط§ظ„ط­ظپط¸.');
        }

        unset($data['asset_files'], $data['active_upload_index']);
        $data['upload_items'] = $uploadItems;

        $assets = app(MediaAssetService::class)->createManyFromUploadedFiles($files, $data);

        /** @var MediaAsset $asset */
        $asset = $assets->last();

        $this->createdAssetsCount = $assets->count();

        return $asset;
    }

    protected function preserveFormDataWhenCreatingAnother(array $data): array
    {
        return [];
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        if ($this->createdAssetsCount > 1) {
            return "طھظ…طھ ط¥ط¶ط§ظپط© {$this->createdAssetsCount} ظ…ظ„ظپط§طھ ط¥ظ„ظ‰ ظ…ظƒطھط¨ط© ط§ظ„ظˆط³ط§ط¦ط· ط¨ظ†ط¬ط§ط­.";
        }

        return 'طھظ…طھ ط¥ط¶ط§ظپط© ظ…ظ„ظپ ط§ظ„ظˆط³ط§ط¦ط· ط¨ظ†ط¬ط§ط­.';
    }

    protected function storeCurrentUploadItemDraft(): void
    {
        $items = array_values(is_array($this->data['upload_items'] ?? null) ? $this->data['upload_items'] : []);
        $activeIndex = (int) ($this->data['active_upload_index'] ?? 0);

        if (! isset($items[$activeIndex])) {
            return;
        }

        $items[$activeIndex] = array_replace_recursive($items[$activeIndex], [
            'title' => is_array($this->data['title'] ?? null) ? $this->data['title'] : ['ar' => null, 'en' => null],
            'alt_text' => is_array($this->data['alt_text'] ?? null) ? $this->data['alt_text'] : ['ar' => null, 'en' => null],
            'caption' => is_array($this->data['caption'] ?? null) ? $this->data['caption'] : ['ar' => null, 'en' => null],
            'description' => is_array($this->data['description'] ?? null) ? $this->data['description'] : ['ar' => null, 'en' => null],
            'credit' => is_array($this->data['credit'] ?? null) ? $this->data['credit'] : ['ar' => null, 'en' => null],
            'mime_type' => $this->data['mime_type'] ?? null,
            'extension' => $this->data['extension'] ?? null,
        ]);

        $this->data['upload_items'] = $items;
    }

    /**
     * @param  array<string, mixed>  $item
     */
    protected function fillFormFromUploadItem(array $item): void
    {
        $this->data['title'] = is_array($item['title'] ?? null) ? $item['title'] : ['ar' => null, 'en' => null];
        $this->data['alt_text'] = is_array($item['alt_text'] ?? null) ? $item['alt_text'] : ['ar' => null, 'en' => null];
        $this->data['caption'] = is_array($item['caption'] ?? null) ? $item['caption'] : ['ar' => null, 'en' => null];
        $this->data['description'] = is_array($item['description'] ?? null) ? $item['description'] : ['ar' => null, 'en' => null];
        $this->data['credit'] = is_array($item['credit'] ?? null) ? $item['credit'] : ['ar' => null, 'en' => null];
        $this->data['mime_type'] = $item['mime_type'] ?? null;
        $this->data['extension'] = $item['extension'] ?? null;
    }

    /**
     * @return array<int, UploadedFile|TemporaryUploadedFile>
     */
    protected function normalizeUploadedFiles(mixed $state): array
    {
        if ($state instanceof TemporaryUploadedFile || $state instanceof UploadedFile) {
            return [$state];
        }

        if (! is_array($state)) {
            return [];
        }

        return array_values(array_filter(
            $state,
            fn (mixed $file): bool => $file instanceof TemporaryUploadedFile || $file instanceof UploadedFile,
        ));
    }
}
