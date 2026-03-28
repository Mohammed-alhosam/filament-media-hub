<?php

namespace Ministry\FilamentMediaHub\Filament\Resources\MediaAssets\Schemas;

use Ministry\FilamentMediaHub\Filament\Support\ResourceForm;
use Ministry\FilamentMediaHub\Models\MediaFolder;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class MediaAssetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            View::make('filament-media-hub::resources.media-assets.components.edit-asset-preview')
                ->visible(fn (?string $operation, mixed $record): bool => $operation === 'edit' && filled($record?->source()))
                ->columnSpanFull(),
            Section::make('الملف')
                ->schema([
                    Hidden::make('upload_items')
                        ->default([]),
                    Hidden::make('active_upload_index')
                        ->default(0)
                        ->dehydrated(false),
                    FileUpload::make('asset_files')
                        ->label('ملفات الوسائط')
                        ->disk('public')
                        ->storeFiles(false)
                        ->multiple()
                        ->visible(fn (string $operation): bool => $operation === 'create')
                        ->required(fn (string $operation): bool => $operation === 'create')
                        ->openable()
                        ->downloadable()
                        ->acceptedFileTypes(self::acceptedFileTypes())
                        ->maxSize(51200)
                        ->afterStateUpdated(function (mixed $state, Get $get, Set $set): void {
                            $files = self::extractUploadedFiles($state);
                            $existingItems = collect(is_array($get('upload_items')) ? $get('upload_items') : []);
                            $previousActiveIndex = (int) ($get('active_upload_index') ?? 0);
                            $uploadItems = self::buildUploadItems($files, $existingItems);

                            if ($uploadItems === []) {
                                $set('upload_items', []);
                                $set('active_upload_index', 0);
                                self::clearEditableFields($set);

                                return;
                            }

                            $activeIndex = self::normalizeActiveUploadIndex($uploadItems, $previousActiveIndex);

                            $set('upload_items', $uploadItems);
                            $set('active_upload_index', $activeIndex);
                            self::fillEditableFieldsFromUploadItem($uploadItems[$activeIndex], $set);
                        })
                        ->helperText('يمكنك رفع ملف واحد أو عدة ملفات دفعة واحدة. عند النقر على أي صورة سيتم عرض بياناتها في نفس النموذج أسفلها.')
                        ->columnSpanFull(),
                    FileUpload::make('asset_file')
                        ->label('استبدال الملف')
                        ->disk('public')
                        ->storeFiles(false)
                        ->visible(fn (string $operation): bool => $operation === 'edit')
                        ->openable()
                        ->downloadable()
                        ->acceptedFileTypes(self::acceptedFileTypes())
                        ->maxSize(51200)
                        ->afterStateUpdated(function (mixed $state, Set $set): void {
                            $file = self::extractUploadedFiles($state)[0] ?? null;

                            if (! $file) {
                                return;
                            }

                            self::fillMetadataFromUploadedFile($file, $set);
                        })
                        ->helperText('يمكنك استبدال الملف الحالي مع الحفاظ على الأصل نفسه وبياناته.')
                        ->columnSpanFull(),
                    View::make('filament-media-hub::resources.media-assets.components.upload-items-editor')
                        ->visible(fn (Get $get, string $operation): bool => $operation === 'create' && count(self::uploadItems($get)) > 0)
                        ->columnSpanFull(),
                ]),
            Section::make('البيانات الأساسية')
                ->schema([
                    ResourceForm::translatable('title', 'العنوان'),
                    Select::make('folder_id')
                        ->label('المجلد')
                        ->options(fn (): array => MediaFolder::query()->orderBy('name')->pluck('name', 'id')->all())
                        ->searchable()
                        ->preload(),
                    Select::make('visibility')
                        ->label('الظهور')
                        ->options([
                            'public' => 'عام',
                            'private' => 'خاص',
                        ])
                        ->default('public')
                        ->required(),
                    TextInput::make('mime_type')
                        ->label('نوع الملف')
                        ->disabled()
                        ->dehydrated(false),
                    TextInput::make('extension')
                        ->label('الامتداد')
                        ->disabled()
                        ->dehydrated(false),
                    Toggle::make('is_active')
                        ->label('نشط')
                        ->default(true),
                    ResourceForm::translatable('alt_text', 'النص البديل')->columnSpanFull(),
                    ResourceForm::translatable('caption', 'التعليق')->columnSpanFull(),
                    ResourceForm::translatable('description', 'الوصف')->columnSpanFull(),
                    ResourceForm::translatable('credit', 'حقوق الاستخدام')->columnSpanFull(),
                ])
                ->columns(2),
        ]);
    }

    /**
     * @return array<int, string>
     */
    protected static function acceptedFileTypes(): array
    {
        return [
            'image/jpeg',
            'image/png',
            'image/webp',
            'image/avif',
            'image/gif',
            'video/mp4',
            'video/webm',
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/vnd.ms-powerpoint',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'text/plain',
        ];
    }

    protected static function fillMetadataFromUploadedFile(UploadedFile|TemporaryUploadedFile $file, Set $set): void
    {
        $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

        $set('title.ar', $filename);
        $set('title.en', $filename);
        $set('mime_type', $file->getMimeType());
        $set('extension', $file->getClientOriginalExtension());
    }

    /**
     * @param  mixed  $state
     * @return array<int, UploadedFile|TemporaryUploadedFile>
     */
    protected static function extractUploadedFiles(mixed $state): array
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

    /**
     * @param  array<int, UploadedFile|TemporaryUploadedFile>  $files
     * @param  Collection<int, array<string, mixed>>  $existingItems
     * @return array<int, array<string, mixed>>
     */
    protected static function buildUploadItems(array $files, Collection $existingItems): array
    {
        $existingByKey = $existingItems
            ->filter(fn (mixed $item): bool => is_array($item) && filled(data_get($item, 'upload_key')))
            ->keyBy(fn (array $item): string => (string) data_get($item, 'upload_key'));

        return collect($files)
            ->values()
            ->map(function (UploadedFile|TemporaryUploadedFile $file, int $index) use ($existingByKey): array {
                $uploadKey = self::uploadedFileKey($file);
                $existing = Arr::wrap($existingByKey->get($uploadKey));
                $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $mimeType = (string) ($file->getMimeType() ?? 'application/octet-stream');
                $previewUrl = null;

                if ($file instanceof TemporaryUploadedFile && str_starts_with($mimeType, 'image/')) {
                    $previewUrl = $file->temporaryUrl();
                }

                return array_replace_recursive([
                    'upload_key' => $uploadKey,
                    'original_name' => $file->getClientOriginalName(),
                    'title' => [
                        'ar' => $filename,
                        'en' => $filename,
                    ],
                    'alt_text' => [
                        'ar' => null,
                        'en' => null,
                    ],
                    'caption' => [
                        'ar' => null,
                        'en' => null,
                    ],
                    'description' => [
                        'ar' => null,
                        'en' => null,
                    ],
                    'credit' => [
                        'ar' => null,
                        'en' => null,
                    ],
                    'mime_type' => $mimeType,
                    'extension' => strtolower((string) $file->getClientOriginalExtension()),
                    'size' => (int) ($file->getSize() ?? 0),
                    'type' => self::inferFileType($mimeType),
                    'preview_url' => $previewUrl,
                    'index' => $index,
                ], $existing);
            })
            ->all();
    }

    /**
     * @param  array<int, array<string, mixed>>  $uploadItems
     */
    protected static function normalizeActiveUploadIndex(array $uploadItems, int $fallback = 0): int
    {
        if ($uploadItems === []) {
            return 0;
        }

        return max(0, min($fallback, count($uploadItems) - 1));
    }

    protected static function uploadedFileKey(UploadedFile|TemporaryUploadedFile $file): string
    {
        $temporaryFilename = method_exists($file, 'getFilename') ? (string) $file->getFilename() : '';

        return sha1(implode('|', [
            $file->getClientOriginalName(),
            $file->getSize(),
            $file->getMimeType(),
            $temporaryFilename,
        ]));
    }

    protected static function inferFileType(string $mimeType): string
    {
        return match (true) {
            str_starts_with($mimeType, 'image/') => 'image',
            str_starts_with($mimeType, 'video/') => 'video',
            default => 'document',
        };
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected static function uploadItems(Get $get): array
    {
        $items = $get('upload_items');

        return is_array($items) ? array_values($items) : [];
    }

    protected static function clearEditableFields(Set $set): void
    {
        $set('title.ar', null);
        $set('title.en', null);
        $set('alt_text.ar', null);
        $set('alt_text.en', null);
        $set('caption.ar', null);
        $set('caption.en', null);
        $set('description.ar', null);
        $set('description.en', null);
        $set('credit.ar', null);
        $set('credit.en', null);
        $set('mime_type', null);
        $set('extension', null);
    }

    /**
     * @param  array<string, mixed>  $item
     */
    protected static function fillEditableFieldsFromUploadItem(array $item, Set $set): void
    {
        $set('title.ar', data_get($item, 'title.ar'));
        $set('title.en', data_get($item, 'title.en'));
        $set('alt_text.ar', data_get($item, 'alt_text.ar'));
        $set('alt_text.en', data_get($item, 'alt_text.en'));
        $set('caption.ar', data_get($item, 'caption.ar'));
        $set('caption.en', data_get($item, 'caption.en'));
        $set('description.ar', data_get($item, 'description.ar'));
        $set('description.en', data_get($item, 'description.en'));
        $set('credit.ar', data_get($item, 'credit.ar'));
        $set('credit.en', data_get($item, 'credit.en'));
        $set('mime_type', data_get($item, 'mime_type'));
        $set('extension', data_get($item, 'extension'));
    }
}





