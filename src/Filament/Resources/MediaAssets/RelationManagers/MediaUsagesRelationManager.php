<?php

namespace Alhosam\FilamentMediaHub\Filament\Resources\MediaAssets\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class MediaUsagesRelationManager extends RelationManager
{
    protected static string $relationship = 'usages';

    protected static ?string $title = 'ط£ظ…ط§ظƒظ† ط§ظ„ط§ط³طھط®ط¯ط§ظ…';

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
                    ->label('ط§ظ„ظ†ظˆط¹')
                    ->formatStateUsing(fn (?string $state): string => $this->formatUsableType($state)),
                TextColumn::make('usable_id')
                    ->label('ط§ظ„ط³ط¬ظ„')
                    ->badge(),
                TextColumn::make('context')
                    ->label('ط§ظ„ط³ظٹط§ظ‚')
                    ->placeholder('ط¹ط§ظ…'),
                TextColumn::make('position')
                    ->label('ط§ظ„طھط±طھظٹط¨')
                    ->placeholder('-'),
                TextColumn::make('created_at')
                    ->label('ط£ط¶ظٹظپ ظپظٹ')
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
