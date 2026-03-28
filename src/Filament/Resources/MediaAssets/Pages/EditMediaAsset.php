<?php

namespace Ministry\FilamentMediaHub\Filament\Resources\MediaAssets\Pages;

use Ministry\FilamentMediaHub\Filament\Resources\MediaAssets\MediaAssetResource;
use Ministry\FilamentMediaHub\Models\MediaAsset;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Http\UploadedFile;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class EditMediaAsset extends EditRecord
{
    protected static string $resource = MediaAssetResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $file = $data['asset_file'] ?? null;

        unset($data['asset_file']);

        if ($file instanceof TemporaryUploadedFile || $file instanceof UploadedFile) {
            /** @var MediaAsset $record */
            $record = $this->getRecord();

            $record
                ->addMedia($file)
                ->usingName($record->displayTitle())
                ->usingFileName($file->hashName())
                ->toMediaCollection('asset', $record->disk ?: 'public');

            $data['type'] = $record->inferTypeFromMime($file->getMimeType() ?? 'application/octet-stream');
            $data['extension'] = $file->getClientOriginalExtension();
            $data['mime_type'] = $file->getMimeType();
            $data['size'] = $file->getSize();
        }

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->visible(fn (): bool => MediaAssetResource::canDelete($this->getRecord())),
        ];
    }
}






