<?php

namespace Alhosam\FilamentMediaHub\Filament\Resources\MediaAssets;

use Alhosam\FilamentMediaHub\Filament\Resources\MediaAssets\Pages\CreateMediaAsset;
use Alhosam\FilamentMediaHub\Filament\Resources\MediaAssets\Pages\EditMediaAsset;
use Alhosam\FilamentMediaHub\Filament\Resources\MediaAssets\Pages\ListMediaAssets;
use Alhosam\FilamentMediaHub\Filament\Resources\MediaAssets\RelationManagers\MediaUsagesRelationManager;
use Alhosam\FilamentMediaHub\Filament\Resources\MediaAssets\Schemas\MediaAssetForm;
use Alhosam\FilamentMediaHub\Filament\Resources\MediaAssets\Tables\MediaAssetsTable;
use Alhosam\FilamentMediaHub\Models\MediaAsset;
use Alhosam\FilamentMediaHub\Support\MediaHub;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class MediaAssetResource extends Resource
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|\UnitEnum|null $navigationGroup = 'ط§ظ„طµظپط­ط© ط§ظ„ط±ط¦ظٹط³ظٹط© ظˆط§ظ„ط¥ط¹ط¯ط§ط¯ط§طھ';

    protected static ?string $modelLabel = 'ط£طµظ„ ظˆط³ط§ط¦ط·';

    protected static ?string $pluralModelLabel = 'ظ…ظƒطھط¨ط© ط§ظ„ظˆط³ط§ط¦ط·';

    protected static ?int $navigationSort = 70;

    public static function getModel(): string
    {
        return MediaHub::mediaAssetModel();
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->can('media.view') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('media.create') ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->can('media.update') ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        if (! (auth()->user()?->can('media.delete') ?? false)) {
            return false;
        }

        if ($record instanceof MediaAsset) {
            $usagesCount = $record->relationLoaded('usages')
                ? $record->usages->count()
                : ($record->usages_count ?? null);

            if ($usagesCount !== null) {
                return (int) $usagesCount === 0;
            }

            return ! $record->usages()->exists();
        }

        return true;
    }

    public static function form(Schema $schema): Schema
    {
        return MediaAssetForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MediaAssetsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            MediaUsagesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMediaAssets::route('/'),
            'create' => CreateMediaAsset::route('/create'),
            'edit' => EditMediaAsset::route('/{record}/edit'),
        ];
    }
}
