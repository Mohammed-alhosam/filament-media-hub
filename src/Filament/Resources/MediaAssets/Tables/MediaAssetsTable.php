<?php

namespace Ministry\FilamentMediaHub\Filament\Resources\MediaAssets\Tables;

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
                    ->label('العنوان')
                    ->hidden()
                    ->searchable([
                        'title->ar',
                        'title->en',
                        'slug',
                        'mime_type',
                        'extension',
                    ]),
                TextColumn::make('folder.name')
                    ->label('المجلد')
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
                    ->label('نوع الأصل')
                    ->options([
                        'image' => 'صورة',
                        'video' => 'فيديو',
                        'document' => 'مستند',
                    ]),
                SelectFilter::make('folder_id')
                    ->label('المجلد')
                    ->relationship('folder', 'name'),
                SelectFilter::make('visibility')
                    ->label('الظهور')
                    ->options([
                        'public' => 'عام',
                        'private' => 'خاص',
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
            ->emptyStateHeading('لا توجد ملفات في مكتبة الوسائط حتى الآن')
            ->emptyStateDescription('ابدأ برفع ملفات جديدة أو أنشئ مجلدات لتنظيم المكتبة بشكل أفضل.')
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
                return number_format($size, 1) . ' ' . $unit;
            }

            $size /= 1024;
        }

        return "{$bytes} B";
    }
}





