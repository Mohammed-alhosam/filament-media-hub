<?php

namespace Alhosam\FilamentMediaHub\Filament\Resources\MediaAssets\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MediaAssetsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('ط§ظ„ط¹ظ†ظˆط§ظ†')
                    ->hidden()
                    ->searchable([
                        'title->ar',
                        'title->en',
                        'slug',
                        'mime_type',
                        'extension',
                    ]),
                TextColumn::make('folder.name')
                    ->label('ط§ظ„ظ…ط¬ظ„ط¯')
                    ->hidden()
                    ->searchable(
                        query: fn (Builder $query, string $search): Builder => $query->whereHas(
                            'folder',
                            fn (Builder $folderQuery): Builder => $folderQuery->where('name', 'like', "%{$search}%"),
                        ),
                    ),
                ViewColumn::make('card')
                    ->label('')
                    ->view('filament-media-hub::resources.media-assets.tables.columns.asset-card'),
            ])
            ->contentGrid([
                'sm' => 2,
                'md' => 3,
                'xl' => 4,
                '2xl' => 6,
            ])
            ->defaultSort('updated_at', 'desc')
            ->filters([
                SelectFilter::make('type')
                    ->label('ظ†ظˆط¹ ط§ظ„ط£طµظ„')
                    ->options([
                        'image' => 'طµظˆط±ط©',
                        'video' => 'ظپظٹط¯ظٹظˆ',
                        'document' => 'ظ…ط³طھظ†ط¯',
                    ]),
                SelectFilter::make('folder_id')
                    ->label('ط§ظ„ظ…ط¬ظ„ط¯')
                    ->relationship('folder', 'name'),
                SelectFilter::make('visibility')
                    ->label('ط§ظ„ط¸ظ‡ظˆط±')
                    ->options([
                        'public' => 'ط¹ط§ظ…',
                        'private' => 'ط®ط§طµ',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('ظ„ط§ طھظˆط¬ط¯ ظ…ظ„ظپط§طھ ظپظٹ ظ…ظƒطھط¨ط© ط§ظ„ظˆط³ط§ط¦ط· ط­طھظ‰ ط§ظ„ط¢ظ†')
            ->emptyStateDescription('ط§ط¨ط¯ط£ ط¨ط±ظپط¹ ظ…ظ„ظپط§طھ ط¬ط¯ظٹط¯ط© ط£ظˆ ط£ظ†ط´ط¦ ظ…ط¬ظ„ط¯ط§طھ ظ„طھظ†ط¸ظٹظ… ط§ظ„ظ…ظƒطھط¨ط© ط¨ط´ظƒظ„ ط£ظپط¶ظ„.')
            ->paginated([24, 48, 96]);
    }

    public static function formatBytes(?int $bytes): string
    {
        if (! $bytes) {
            return '-';
        }

        if ($bytes < 1024) {
            return "{$bytes} B";
        }

        $units = ['KB', 'MB', 'GB', 'TB'];
        $size = $bytes / 1024;

        foreach ($units as $unit) {
            if ($size < 1024 || $unit === 'TB') {
                return number_format($size, 1).' '.$unit;
            }

            $size /= 1024;
        }

        return "{$bytes} B";
    }
}
