<?php

namespace Alhosam\FilamentMediaHub\Filament\Resources\MediaFolders;

use Alhosam\FilamentMediaHub\Filament\Resources\MediaFolders\Pages\CreateMediaFolder;
use Alhosam\FilamentMediaHub\Filament\Resources\MediaFolders\Pages\EditMediaFolder;
use Alhosam\FilamentMediaHub\Filament\Resources\MediaFolders\Pages\ListMediaFolders;
use Alhosam\FilamentMediaHub\Filament\Resources\MediaFolders\Schemas\MediaFolderForm;
use Alhosam\FilamentMediaHub\Filament\Resources\MediaFolders\Tables\MediaFoldersTable;
use Alhosam\FilamentMediaHub\Support\MediaHub;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class MediaFolderResource extends Resource
{
    protected static bool $shouldRegisterNavigation = false;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFolder;

    protected static string|\UnitEnum|null $navigationGroup = 'ط§ظ„طµظپط­ط© ط§ظ„ط±ط¦ظٹط³ظٹط© ظˆط§ظ„ط¥ط¹ط¯ط§ط¯ط§طھ';

    protected static ?string $modelLabel = 'ظ…ط¬ظ„ط¯ ظˆط³ط§ط¦ط·';

    protected static ?string $pluralModelLabel = 'ظ…ط¬ظ„ط¯ط§طھ ط§ظ„ظˆط³ط§ط¦ط·';

    protected static ?int $navigationSort = 71;

    public static function getModel(): string
    {
        return MediaHub::mediaFolderModel();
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
        return auth()->user()?->can('media.delete') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return MediaFolderForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MediaFoldersTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMediaFolders::route('/'),
            'create' => CreateMediaFolder::route('/create'),
            'edit' => EditMediaFolder::route('/{record}/edit'),
        ];
    }
}
