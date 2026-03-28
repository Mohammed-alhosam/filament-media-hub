<?php

namespace Ministry\FilamentMediaHub\Filament\Resources\MediaAssets\Pages;

use Ministry\FilamentMediaHub\Filament\Resources\MediaAssets\MediaAssetResource;
use Ministry\FilamentMediaHub\Models\MediaAsset;
use Ministry\FilamentMediaHub\Models\MediaFolder;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class ListMediaAssets extends ListRecords
{
    public array $selectedAssetIds = [];

    protected static string $resource = MediaAssetResource::class;

    protected string $view = 'filament-media-hub::resources.media-assets.pages.library';

    protected Width | string | null $maxContentWidth = 'full';

    protected function getHeaderActions(): array
    {
        if ($this->isTrashView()) {
            return [
                Action::make('backToLibrary')
                    ->label('العودة إلى المكتبة')
                    ->url($this->getLibraryUrl([
                        'scope' => null,
                        'folder' => null,
                        'mediaPage' => null,
                    ]), shouldOpenInNewTab: false),
            ];
        }

        return [
            CreateAction::make()
                ->label('رفع ملفات'),
            $this->createFolderAction(),
            Action::make('openTrash')
                ->label('سلة المحذوفات')
                ->icon('heroicon-o-trash')
                ->url($this->getLibraryUrl([
                    'scope' => 'trash',
                    'folder' => null,
                    'mediaPage' => null,
                ]), shouldOpenInNewTab: false),
            $this->editFolderAction()->extraAttributes(['style' => 'display: none']),
            $this->deleteFolderAction()->extraAttributes(['style' => 'display: none']),
        ];
    }

    protected function createFolderAction(): Action
    {
        return Action::make('createFolder')
            ->label('إضافة مجلد')
            ->icon('heroicon-o-folder-plus')
            ->modalHeading('إضافة مجلد جديد')
            ->modalDescription('أنشئ مجلدًا جديدًا داخل المكتبة دون مغادرة الصفحة.')
            ->modalSubmitActionLabel('إنشاء المجلد')
            ->form($this->getFolderFormSchema())
            ->fillForm(fn (): array => [
                'parent_id' => $this->getDefaultParentFolderId(),
                'sort_order' => 0,
                'is_active' => true,
            ])
            ->action(function (array $data): void {
                $parentId = filled(data_get($data, 'parent_id')) ? (int) data_get($data, 'parent_id') : null;

                if (MediaFolder::nameExistsInLevel((string) data_get($data, 'name'), $parentId)) {
                    Notification::make()
                        ->danger()
                        ->title('اسم المجلد مستخدم بالفعل في هذا المستوى')
                        ->body('اختر اسمًا مختلفًا أو غيّر المجلد الأب قبل الحفظ.')
                        ->send();

                    return;
                }

                $folder = MediaFolder::query()->create($data);

                Notification::make()
                    ->success()
                    ->title('تم إنشاء المجلد بنجاح')
                    ->send();

                $this->redirect($this->getLibraryUrl([
                    'folder' => $folder->parent_id ?: $folder->getKey(),
                    'mediaPage' => null,
                ]), navigate: true);
            });
    }

    protected function editFolderAction(): Action
    {
        return Action::make('editFolder')
            ->modalHeading('تعديل المجلد')
            ->modalDescription('حدّث بيانات المجلد من داخل مكتبة الوسائط.')
            ->modalSubmitActionLabel('حفظ التعديلات')
            ->form($this->getFolderFormSchema())
            ->mountUsing(function (Action $action, Schema $schema): void {
                $folder = MediaFolder::query()->findOrFail((int) ($action->getArguments()['folder'] ?? 0));

                $schema->fill([
                    'name' => $folder->name,
                    'parent_id' => $folder->parent_id,
                    'sort_order' => $folder->sort_order,
                    'is_active' => $folder->is_active,
                ]);
            })
            ->action(function (array $data, Action $action): void {
                $folder = MediaFolder::query()->findOrFail((int) ($action->getArguments()['folder'] ?? 0));
                $parentId = filled(data_get($data, 'parent_id')) ? (int) data_get($data, 'parent_id') : null;

                if (! $folder->canMoveToParent($parentId)) {
                    Notification::make()
                        ->danger()
                        ->title('لا يمكن جعل المجلد الأب أحد أبنائه أو نفسه')
                        ->body('اختر مجلدًا أعلى في الشجرة أو اترك الحقل فارغًا لوضعه في الجذر.')
                        ->send();

                    return;
                }

                if (MediaFolder::nameExistsInLevel((string) data_get($data, 'name'), $parentId, $folder->getKey())) {
                    Notification::make()
                        ->danger()
                        ->title('اسم المجلد مستخدم بالفعل في هذا المستوى')
                        ->body('لا يمكن حفظ المجلد داخل هذا الأب لأن اسمًا مطابقًا موجود مسبقًا.')
                        ->send();

                    return;
                }

                $folder->update($data);

                Notification::make()
                    ->success()
                    ->title('تم تحديث المجلد')
                    ->send();
            });
    }

    protected function deleteFolderAction(): Action
    {
        return Action::make('deleteFolder')
            ->modalHeading('حذف المجلد')
            ->modalDescription('إذا كان المجلد يحتوي على مجلدات فرعية أو ملفات، اختر وجهة لنقلها قبل الحذف.')
            ->modalSubmitActionLabel('نقل المحتويات ثم الحذف')
            ->color('danger')
            ->form([
                Select::make('target_folder_id')
                    ->label('انقل المحتويات إلى')
                    ->options(
                        fn (Action $action): array => $this->getFolderMoveOptions(
                            (int) ($action->getArguments()['folder'] ?? 0),
                        ),
                    )
                    ->searchable()
                    ->preload()
                    ->native(false)
                    ->placeholder('اختر مجلدًا آخر أو الجذر'),
            ])
            ->action(function (array $data, Action $action): void {
                $this->deleteFolderWithTransfer(
                    (int) ($action->getArguments()['folder'] ?? 0),
                    data_get($data, 'target_folder_id'),
                );
            });
    }

    protected function getViewData(): array
    {
        $folders = $this->getCurrentFolderItems();
        $assets = $this->getMediaAssetsPaginator();
        $visibleAssetIds = $assets->getCollection()
            ->pluck('id')
            ->map(fn (mixed $id): int => (int) $id)
            ->all();

        return [
            'folders' => $folders,
            'assets' => $assets,
            'visibleAssetIds' => $visibleAssetIds,
            'allAssetsCount' => $this->isTrashView()
                ? MediaAsset::onlyTrashed()->count()
                : MediaAsset::query()->count(),
            'uncategorizedAssetsCount' => $this->isTrashView()
                ? MediaFolder::onlyTrashed()->count()
                : MediaAsset::query()->whereNull('folder_id')->count(),
            'activeFolderId' => $this->getActiveFolderId(),
            'activeFolder' => $this->getActiveFolder(),
            'breadcrumbs' => $this->getFolderBreadcrumbs(),
            'search' => $this->getSearchQuery(),
            'selectedType' => $this->getSelectedType(),
            'selectedSort' => $this->getSelectedSort(),
            'dateFrom' => $this->getDateFrom(),
            'dateTo' => $this->getDateTo(),
            'perPage' => $this->getPerPage(),
            'selectedAssetsCount' => count($this->selectedAssetIds),
            'isTrashView' => $this->isTrashView(),
            'typeOptions' => [
                '' => 'كل الأنواع',
                'image' => 'صور',
                'video' => 'فيديو',
                'document' => 'مستندات',
            ],
            'sortOptions' => [
                'date_desc' => 'الأحدث أولًا',
                'date_asc' => 'الأقدم أولًا',
                'name_asc' => 'الاسم من أ إلى ي',
                'name_desc' => 'الاسم من ي إلى أ',
                'type_asc' => 'حسب النوع',
                'usage_desc' => 'الأكثر استخدامًا',
                'usage_asc' => 'الأقل استخدامًا',
            ],
        ];
    }

    protected function getFolderFormSchema(): array
    {
        return [
            TextInput::make('name')
                ->label('اسم المجلد')
                ->required()
                ->maxLength(255),
            Select::make('parent_id')
                ->label('المجلد الأب')
                ->options(
                    fn (Action $action): array => $this->getAvailableParentFolderOptions(
                        (int) ($action->getArguments()['folder'] ?? 0),
                    ),
                )
                ->searchable()
                ->preload()
                ->native(false),
            TextInput::make('sort_order')
                ->label('الترتيب')
                ->numeric()
                ->default(0),
            Toggle::make('is_active')
                ->label('نشط')
                ->default(true),
        ];
    }

    protected function getAvailableParentFolderOptions(?int $currentFolderId = null): array
    {
        $excludedIds = [];

        if ($currentFolderId) {
            $folder = MediaFolder::query()->find($currentFolderId);
            $excludedIds = $folder?->descendantAndSelfIds() ?? [];
        }

        return MediaFolder::query()
            ->when(
                filled($excludedIds),
                fn (Builder $query): Builder => $query->whereNotIn('id', $excludedIds),
            )
            ->orderBy('name')
            ->pluck('name', 'id')
            ->all();
    }

    protected function getFolderMoveOptions(int $currentFolderId): array
    {
        return ['__root__' => 'الجذر'] + $this->getAvailableParentFolderOptions($currentFolderId);
    }

    public function updatedSelectedAssetIds(): void
    {
        $this->selectedAssetIds = collect($this->selectedAssetIds)
            ->filter()
            ->map(fn (mixed $id): int => (int) $id)
            ->unique()
            ->values()
            ->all();
    }

    public function selectAllVisibleAssets(array $assetIds): void
    {
        $this->selectedAssetIds = collect($assetIds)
            ->map(fn (mixed $id): int => (int) $id)
            ->unique()
            ->values()
            ->all();
    }

    public function clearSelection(): void
    {
        $this->selectedAssetIds = [];
    }

    public function deleteAsset(int $assetId): void
    {
        $asset = MediaAsset::query()->findOrFail($assetId);

        if (! static::getResource()::canDelete($asset)) {
            Notification::make()
                ->danger()
                ->title('لا يمكن حذف هذا الملف')
                ->body('الملف مستخدم حاليًا داخل محتوى موجود، ويجب إزالة استخدامه أولًا.')
                ->send();

            return;
        }

        try {
            $asset->delete();
        } catch (ValidationException $exception) {
            Notification::make()
                ->danger()
                ->title('لا يمكن حذف هذا الملف')
                ->body(collect($exception->errors())->flatten()->first() ?? 'الملف مستخدم حاليًا داخل محتوى آخر.')
                ->send();

            return;
        }

        $this->selectedAssetIds = array_values(array_diff($this->selectedAssetIds, [$assetId]));

        Notification::make()
            ->success()
            ->title('تم نقل الملف إلى سلة المحذوفات')
            ->send();
    }

    public function restoreAsset(int $assetId): void
    {
        $asset = MediaAsset::onlyTrashed()->findOrFail($assetId);

        abort_unless(auth()->user()?->can('media.update') ?? false, 403);

        $folderId = $asset->folder_id;

        if ($folderId && MediaFolder::withTrashed()->whereKey($folderId)->whereNotNull('deleted_at')->exists()) {
            $asset->folder_id = null;
        }

        $asset->restore();
        $asset->save();

        Notification::make()
            ->success()
            ->title('تمت استعادة الملف')
            ->send();
    }

    public function restoreFolder(int $folderId): void
    {
        $folder = MediaFolder::onlyTrashed()->findOrFail($folderId);

        abort_unless(auth()->user()?->can('media.update') ?? false, 403);

        $parentId = $folder->parent_id;

        if ($parentId && MediaFolder::withTrashed()->whereKey($parentId)->whereNotNull('deleted_at')->exists()) {
            $folder->parent_id = null;
        }

        $folder->restore();
        $folder->save();

        Notification::make()
            ->success()
            ->title('تمت استعادة المجلد')
            ->send();
    }

    public function requestDeleteFolder(int $folderId): void
    {
        $folder = MediaFolder::query()
            ->withCount(['assets', 'children'])
            ->findOrFail($folderId);

        if (($folder->assets_count === 0) && ($folder->children_count === 0)) {
            $folder->delete();

            Notification::make()
                ->success()
                ->title('تم نقل المجلد إلى سلة المحذوفات')
                ->send();

            if ($this->getActiveFolderId() === $folderId) {
                $this->redirect($this->getLibraryUrl([
                    'folder' => $folder->parent_id,
                    'mediaPage' => null,
                ]), navigate: true);
            }

            return;
        }

        $this->mountAction('deleteFolder', ['folder' => $folderId]);
    }

    public function openEditFolderModal(int $folderId): void
    {
        $this->mountAction('editFolder', ['folder' => $folderId]);
    }

    public function deleteFolderWithTransfer(int $folderId, mixed $targetFolderValue = null): bool
    {
        $folder = MediaFolder::query()
            ->withCount(['assets', 'children'])
            ->findOrFail($folderId);

        abort_unless(auth()->user()?->can('media.delete') ?? false, 403);

        $hasContents = ($folder->assets_count > 0) || ($folder->children_count > 0);

        if ($hasContents && blank($targetFolderValue)) {
            Notification::make()
                ->danger()
                ->title('يجب اختيار وجهة لنقل محتويات المجلد قبل الحذف')
                ->send();

            return false;
        }

        $targetFolderId = match (true) {
            blank($targetFolderValue) => null,
            $targetFolderValue === '__root__' => null,
            default => (int) $targetFolderValue,
        };

        if (filled($targetFolderId) && ! $folder->canMoveToParent($targetFolderId)) {
            Notification::make()
                ->danger()
                ->title('لا يمكن نقل المحتويات إلى هذا المجلد')
                ->send();

            return false;
        }

        $childFolders = MediaFolder::query()
            ->where('parent_id', $folder->getKey())
            ->get(['id', 'name']);

        $conflictingNames = MediaFolder::conflictingNamesForTargetParent(
            $childFolders->pluck('name')->all(),
            $targetFolderId,
            $childFolders->pluck('id')->map(fn (mixed $id): int => (int) $id)->all(),
        );

        if ($conflictingNames !== []) {
            Notification::make()
                ->danger()
                ->title('تعذر حذف المجلد بسبب تعارض أسماء في الوجهة الجديدة')
                ->body('الأسماء المتعارضة: ' . implode('، ', $conflictingNames))
                ->send();

            return false;
        }

        MediaFolder::query()
            ->where('parent_id', $folder->getKey())
            ->update(['parent_id' => $targetFolderId]);

        MediaAsset::query()
            ->where('folder_id', $folder->getKey())
            ->update(['folder_id' => $targetFolderId]);

        $fallbackFolderId = $targetFolderId ?? $folder->parent_id;
        $wasActiveFolder = $this->getActiveFolderId() === $folder->getKey();

        $folder->delete();

        Notification::make()
            ->success()
            ->title('تم نقل المحتويات وحذف المجلد')
            ->send();

        if ($wasActiveFolder) {
            $this->redirect($this->getLibraryUrl([
                'folder' => $fallbackFolderId,
                'mediaPage' => null,
            ]), navigate: true);
        }

        return true;
    }

    public function deleteSelectedAssets(): void
    {
        $assets = MediaAsset::query()
            ->whereIn('id', $this->selectedAssetIds)
            ->get();

        if ($assets->isEmpty()) {
            return;
        }

        $deletedCount = 0;
        $protectedCount = 0;

        $assets->each(function (MediaAsset $asset) use (&$deletedCount, &$protectedCount): void {
            if (! static::getResource()::canDelete($asset)) {
                $protectedCount++;

                return;
            }

            try {
                $asset->delete();
                $deletedCount++;
            } catch (ValidationException) {
                $protectedCount++;
            }
        });

        $this->selectedAssetIds = [];

        if ($deletedCount > 0) {
            Notification::make()
                ->success()
                ->title("تم نقل {$deletedCount} ملف إلى سلة المحذوفات")
                ->send();
        }

        if ($protectedCount > 0) {
            Notification::make()
                ->warning()
                ->title("تم تجاوز {$protectedCount} ملف مستخدم")
                ->body('لم يتم حذف الملفات المرتبطة بمحتوى موجود. أزل الاستخدام أولًا إذا كنت تريد حذفها.')
                ->send();
        }
    }

    public function getLibraryUrl(array $overrides = []): string
    {
        $parameters = array_merge([
            'scope' => $this->getScope(),
            'folder' => $this->getActiveFolderId(),
            'q' => $this->getSearchQuery(),
            'type' => $this->getSelectedType(),
            'sort' => $this->getSelectedSort(),
            'date_from' => $this->getDateFrom(),
            'date_to' => $this->getDateTo(),
            'perPage' => $this->getPerPage(),
            'mediaPage' => request()->query('mediaPage'),
        ], $overrides);

        $parameters = array_filter(
            $parameters,
            fn (mixed $value): bool => filled($value) && $value !== '24' && $value !== 'date_desc',
        );

        return static::getResource()::getUrl('index', $parameters, panel: 'admin');
    }

    protected function getMediaAssetsPaginator(): LengthAwarePaginator
    {
        return $this->applyAssetSorting($this->getMediaAssetsQuery())
            ->paginate(
                perPage: $this->getPerPage(),
                pageName: 'mediaPage',
            )
            ->withQueryString();
    }

    protected function getMediaAssetsQuery(): Builder
    {
        $search = $this->getSearchQuery();
        $selectedType = $this->getSelectedType();
        $activeFolderId = $this->getActiveFolderId();

        $query = MediaAssetResource::getEloquentQuery()
            ->withCount('usages');

        if ($this->isTrashView()) {
            $query
                ->withoutGlobalScopes([SoftDeletingScope::class])
                ->onlyTrashed()
                ->with([
                    'folder' => fn ($folderQuery) => $folderQuery->withTrashed(),
                ]);
        } else {
            $query->with(['folder']);
        }

        return $query
            ->when(
                ! $this->isTrashView() && $activeFolderId === -1,
                fn (Builder $builder): Builder => $builder->whereNull('folder_id'),
            )
            ->when(
                ! $this->isTrashView() && filled($activeFolderId) && $activeFolderId !== -1,
                fn (Builder $builder): Builder => $builder->where('folder_id', $activeFolderId),
            )
            ->when(
                filled($selectedType),
                fn (Builder $builder): Builder => $builder->where('type', $selectedType),
            )
            ->when(
                filled($this->getDateFrom()),
                fn (Builder $builder): Builder => $builder->whereDate('created_at', '>=', $this->getDateFrom()),
            )
            ->when(
                filled($this->getDateTo()),
                fn (Builder $builder): Builder => $builder->whereDate('created_at', '<=', $this->getDateTo()),
            )
            ->when(
                filled($search),
                function (Builder $builder) use ($search): Builder {
                    return $builder->where(function (Builder $nestedQuery) use ($search): void {
                        $nestedQuery
                            ->where('title->ar', 'like', "%{$search}%")
                            ->orWhere('title->en', 'like', "%{$search}%")
                            ->orWhere('slug', 'like', "%{$search}%")
                            ->orWhere('extension', 'like', "%{$search}%")
                            ->orWhereHas(
                                'folder',
                                fn ($folderQuery) => $folderQuery->withTrashed()->where('name', 'like', "%{$search}%"),
                            );
                    });
                },
            );
    }

    protected function applyAssetSorting(Builder $query): Builder
    {
        $titleSortExpression = $this->getTitleSortExpression($query);

        return match ($this->getSelectedSort()) {
            'date_asc' => $query->orderBy('created_at'),
            'name_asc' => $query->orderByRaw("{$titleSortExpression} asc"),
            'name_desc' => $query->orderByRaw("{$titleSortExpression} desc"),
            'type_asc' => $query->orderBy('type')->orderByDesc('created_at'),
            'usage_desc' => $query->orderByDesc('usages_count')->orderByDesc('created_at'),
            'usage_asc' => $query->orderBy('usages_count')->orderByDesc('created_at'),
            default => $query->orderByDesc($this->isTrashView() ? 'deleted_at' : 'created_at'),
        };
    }

    protected function getTitleSortExpression(Builder $query): string
    {
        $driver = $query->getModel()->getConnection()->getDriverName();

        return match ($driver) {
            'sqlite' => "coalesce(json_extract(title, '$.ar'), json_extract(title, '$.en'), slug)",
            'mysql' => "COALESCE(JSON_UNQUOTE(JSON_EXTRACT(title, '$.ar')), JSON_UNQUOTE(JSON_EXTRACT(title, '$.en')), slug)",
            default => 'slug',
        };
    }

    /**
     * @return Collection<int, MediaFolder>
     */
    protected function getCurrentFolderItems(): Collection
    {
        if ($this->isTrashView()) {
            return MediaFolder::query()
                ->withoutGlobalScopes([SoftDeletingScope::class])
                ->onlyTrashed()
                ->withCount(['assets', 'children'])
                ->orderByDesc('deleted_at')
                ->orderBy('name')
                ->get();
        }

        $activeFolderId = $this->getActiveFolderId();

        return MediaFolder::query()
            ->when(
                blank($activeFolderId),
                fn (Builder $query): Builder => $query->whereNull('parent_id'),
            )
            ->when(
                filled($activeFolderId) && $activeFolderId !== -1,
                fn (Builder $query): Builder => $query->where('parent_id', $activeFolderId),
            )
            ->when(
                $activeFolderId === -1,
                fn (Builder $query): Builder => $query->whereRaw('1 = 0'),
            )
            ->withCount(['assets', 'children'])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    /**
     * @return Collection<int, array{label: string, url: string}>
     */
    protected function getFolderBreadcrumbs(): Collection
    {
        if ($this->isTrashView()) {
            return collect([
                [
                    'label' => 'الجذر',
                    'url' => $this->getLibraryUrl([
                        'scope' => null,
                        'folder' => null,
                        'mediaPage' => null,
                    ]),
                ],
                [
                    'label' => 'سلة المحذوفات',
                    'url' => $this->getLibraryUrl([
                        'scope' => 'trash',
                        'folder' => null,
                        'mediaPage' => null,
                    ]),
                ],
            ]);
        }

        $trail = collect();
        $folder = $this->getActiveFolder();

        while ($folder) {
            $trail->push([
                'label' => $folder->name,
                'url' => $this->getLibraryUrl([
                    'folder' => $folder->getKey(),
                    'mediaPage' => null,
                ]),
            ]);

            $folder = $folder->parent;
        }

        $breadcrumbs = collect([
            [
                'label' => 'الجذر',
                'url' => $this->getLibraryUrl([
                    'folder' => null,
                    'mediaPage' => null,
                ]),
            ],
        ])->merge($trail->reverse()->values());

        if ($this->getActiveFolderId() === -1) {
            $breadcrumbs->push([
                'label' => 'غير مصنف',
                'url' => $this->getLibraryUrl([
                    'folder' => -1,
                    'mediaPage' => null,
                ]),
            ]);
        }

        return $breadcrumbs;
    }

    protected function getDefaultParentFolderId(): ?int
    {
        $activeFolderId = $this->getActiveFolderId();

        return $activeFolderId && $activeFolderId !== -1 ? $activeFolderId : null;
    }

    protected function getActiveFolderId(): ?int
    {
        if ($this->isTrashView()) {
            return null;
        }

        if (request()->has('folder')) {
            return (int) request()->query('folder');
        }

        return null;
    }

    protected function getActiveFolder(): ?MediaFolder
    {
        if ($this->isTrashView()) {
            return null;
        }

        $activeFolderId = $this->getActiveFolderId();

        if (! $activeFolderId || $activeFolderId === -1) {
            return null;
        }

        return MediaFolder::query()
            ->with('parent')
            ->find($activeFolderId);
    }

    protected function getSearchQuery(): string
    {
        return trim((string) request()->query('q', ''));
    }

    protected function getSelectedType(): ?string
    {
        $type = request()->query('type');

        return filled($type) ? (string) $type : null;
    }

    protected function getSelectedSort(): string
    {
        $sort = (string) request()->query('sort', 'date_desc');
        $allowed = ['date_desc', 'date_asc', 'name_asc', 'name_desc', 'type_asc', 'usage_desc', 'usage_asc'];

        return in_array($sort, $allowed, true) ? $sort : 'date_desc';
    }

    protected function getDateFrom(): ?string
    {
        $date = trim((string) request()->query('date_from', ''));

        return filled($date) ? $date : null;
    }

    protected function getDateTo(): ?string
    {
        $date = trim((string) request()->query('date_to', ''));

        return filled($date) ? $date : null;
    }

    protected function getPerPage(): int
    {
        $allowedValues = [24, 48, 96];
        $perPage = (int) request()->query('perPage', 24);

        return in_array($perPage, $allowedValues, true) ? $perPage : 24;
    }

    protected function getScope(): ?string
    {
        $scope = trim((string) request()->query('scope', ''));

        return filled($scope) ? $scope : null;
    }

    protected function isTrashView(): bool
    {
        return $this->getScope() === 'trash';
    }
}






