<?php

namespace Ministry\FilamentMediaHub\Filament\Support;

use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Ministry\FilamentMediaHub\Filament\Components\MediaHubPicker as MediaHubPickerField;

/**
 * @deprecated Prefer \Ministry\FilamentMediaHub\Filament\Components\MediaHubPicker directly.
 * This helper remains only for backward compatibility with older host resources.
 */
class MediaAssetPicker
{
    public static function featured(
        string $assetField = 'featured_media_asset_id',
        string $uploadField = 'new_featured_media_asset',
        string $label = 'الصورة الرئيسية',
        bool $libraryOnly = false,
    ): Section {
        return self::makeSection(
            label: $label,
            assetField: $assetField,
            uploadField: $uploadField,
            types: ['image'],
            multiple: false,
            uploadLabel: 'أو ارفع صورة جديدة',
            libraryOnly: $libraryOnly,
        );
    }

    public static function gallery(
        string $assetField = 'gallery_media_asset_ids',
        string $uploadField = 'new_gallery_media_assets',
        string $label = 'معرض الصور',
        bool $libraryOnly = false,
    ): Section {
        return self::makeSection(
            label: $label,
            assetField: $assetField,
            uploadField: $uploadField,
            types: ['image'],
            multiple: true,
            uploadLabel: 'أو ارفع صورًا جديدة',
            libraryOnly: $libraryOnly,
        );
    }

    public static function documents(
        string $assetField = 'document_media_asset_ids',
        string $uploadField = 'new_document_media_assets',
        string $label = 'المرفقات',
        bool $libraryOnly = false,
    ): Section {
        return self::makeSection(
            label: $label,
            assetField: $assetField,
            uploadField: $uploadField,
            types: ['document'],
            multiple: true,
            uploadLabel: 'أو ارفع ملفات جديدة',
            libraryOnly: $libraryOnly,
        );
    }

    protected static function makeSection(
        string $label,
        string $assetField,
        string $uploadField,
        array $types,
        bool $multiple,
        string $uploadLabel,
        bool $libraryOnly = false,
    ): Section {
        $schema = [];

        if (! $libraryOnly) {
            $schema[] = $multiple
                ? self::multipleUpload($uploadField, $uploadLabel, in_array('image', $types, true))
                : self::singleUpload($uploadField, $uploadLabel, in_array('image', $types, true));
        }

        $schema[] = MediaHubPickerField::make($assetField)
            ->hiddenLabel()
            ->pickerLabel($label)
            ->pickerTypes($types)
            ->multiple($multiple)
            ->uploadField($libraryOnly ? null : $uploadField)
            ->libraryOnly($libraryOnly);

        return Section::make($label)
            ->schema($schema)
            ->columns(2)
            ->collapsible();
    }

    protected static function singleUpload(string $name, string $label, bool $image = false): FileUpload
    {
        $field = FileUpload::make($name)
            ->label($label)
            ->disk(config('filament-media-hub.disk', 'public'))
            ->storeFiles(false)
            ->previewable()
            ->openable()
            ->downloadable()
            ->helperText('سينشأ أصل وسائط جديد في المكتبة عند حفظ السجل.');

        if ($image) {
            $field
                ->image()
                ->imageEditor()
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/avif', 'image/gif']);
        }

        return $field;
    }

    protected static function multipleUpload(string $name, string $label, bool $image = false): FileUpload
    {
        return self::singleUpload($name, $label, $image)
            ->multiple()
            ->reorderable()
            ->appendFiles();
    }
}
