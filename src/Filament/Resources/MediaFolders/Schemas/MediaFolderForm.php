<?php

namespace Alhosam\FilamentMediaHub\Filament\Resources\MediaFolders\Schemas;

use Alhosam\FilamentMediaHub\Models\MediaFolder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MediaFolderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('ط¨ظٹط§ظ†ط§طھ ط§ظ„ظ…ط¬ظ„ط¯')
                ->schema([
                    TextInput::make('name')
                        ->label('ط§ظ„ط§ط³ظ…')
                        ->required()
                        ->maxLength(255),
                    Select::make('parent_id')
                        ->label('ط§ظ„ظ…ط¬ظ„ط¯ ط§ظ„ط£ط¨')
                        ->options(fn (): array => MediaFolder::query()->orderBy('name')->pluck('name', 'id')->all())
                        ->searchable()
                        ->preload(),
                    TextInput::make('sort_order')
                        ->label('ط§ظ„طھط±طھظٹط¨')
                        ->numeric()
                        ->default(0),
                    Toggle::make('is_active')
                        ->label('ظ†ط´ط·')
                        ->default(true),
                ])
                ->columns(2),
        ]);
    }
}
