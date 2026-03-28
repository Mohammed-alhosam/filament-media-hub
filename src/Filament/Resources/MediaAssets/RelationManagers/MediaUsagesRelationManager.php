<?php

namespace Ministry\FilamentMediaHub\Filament\Resources\MediaAssets\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class MediaUsagesRelationManager extends RelationManager
{
    protected static string $relationship = 'usages';

    protected static ?string $title = 'أماكن الاستخدام';

    public function isReadOnly(): bool
    {
        return true;
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('usable_type')
                    ->label('النوع')
                    ->formatStateUsing(fn (?string $state): string => $this->formatUsableType($state)),
                TextColumn::make('usable_id')
                    ->label('السجل')
                    ->badge(),
                TextColumn::make('context')
                    ->label('السياق')
                    ->placeholder('عام'),
                TextColumn::make('position')
                    ->label('الترتيب')
                    ->placeholder('-'),
                TextColumn::make('created_at')
                    ->label('أضيف في')
                    ->dateTime('Y-m-d h:i A'),
            ])
            ->headerActions([])
            ->actions([])
            ->bulkActions([]);
    }

    protected function formatUsableType(?string $state): string
    {
        if (blank($state)) {
            return '-';
        }

        $baseName = class_basename($state);

        return Str::headline(str_replace(['_', '-'], ' ', $baseName));
    }
}
