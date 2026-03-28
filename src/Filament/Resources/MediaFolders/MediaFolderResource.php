<?php

namespace Ministry\FilamentMediaHub\Filament\Resources\MediaFolders;

use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Ministry\FilamentMediaHub\Filament\Resources\MediaFolders\Pages\CreateMediaFolder;
use Ministry\FilamentMediaHub\Filament\Resources\MediaFolders\Pages\EditMediaFolder;
use Ministry\FilamentMediaHub\Filament\Resources\MediaFolders\Pages\ListMediaFolders;
use Ministry\FilamentMediaHub\Filament\Resources\MediaFolders\Schemas\MediaFolderForm;
use Ministry\FilamentMediaHub\Filament\Resources\MediaFolders\Tables\MediaFoldersTable;
use Ministry\FilamentMediaHub\Models\MediaFolder;
use Ministry\FilamentMediaHub\Support\MediaHub;

class MediaFolderResource extends Resource
{
    protected static bool $shouldRegisterNavigation = false;

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedFolder;

    protected static string | \UnitEnum | null $navigationGroup = 'الصفحة الرئيسية والإعدادات';

    protected static ?string $modelLabel = 'مجلد وسائط';

    protected static ?string $pluralModelLabel = 'مجلدات الوسائط';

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
