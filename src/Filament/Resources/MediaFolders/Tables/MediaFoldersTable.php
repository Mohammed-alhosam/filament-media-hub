<?php

namespace Ministry\FilamentMediaHub\Filament\Resources\MediaFolders\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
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
                    ->label('الاسم')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('slug')
                    ->label('المعرف')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('parent.name')
                    ->label('الأب')
                    ->placeholder('مجلد رئيسي'),
                TextColumn::make('assets_count')
                    ->label('عدد الأصول')
                    ->counts('assets')
                    ->badge(),
                TextColumn::make('sort_order')
                    ->label('الترتيب')
                    ->badge(),
                IconColumn::make('is_active')
                    ->label('نشط')
                    ->boolean(),
            ])
            ->defaultSort('sort_order')
            ->filters([])
            ->recordActions([
                \Filament\Actions\EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}





