<?php

namespace Alhosam\FilamentMediaHub\Filament\Resources\MediaFolders\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MediaFoldersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('ط§ظ„ط§ط³ظ…')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('slug')
                    ->label('ط§ظ„ظ…ط¹ط±ظپ')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('parent.name')
                    ->label('ط§ظ„ط£ط¨')
                    ->placeholder('ظ…ط¬ظ„ط¯ ط±ط¦ظٹط³ظٹ'),
                TextColumn::make('assets_count')
                    ->label('ط¹ط¯ط¯ ط§ظ„ط£طµظˆظ„')
                    ->counts('assets')
                    ->badge(),
                TextColumn::make('sort_order')
                    ->label('ط§ظ„طھط±طھظٹط¨')
                    ->badge(),
                IconColumn::make('is_active')
                    ->label('ظ†ط´ط·')
                    ->boolean(),
            ])
            ->defaultSort('sort_order')
            ->filters([])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
