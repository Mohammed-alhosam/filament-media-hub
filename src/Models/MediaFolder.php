<?php

namespace Alhosam\FilamentMediaHub\Models;

use Alhosam\FilamentMediaHub\Support\MediaHub;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class MediaFolder extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'parent_id',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $folder): void {
            if (blank($folder->slug)) {
                $folder->slug = static::generateUniqueSlug($folder->name);
            }
        });

        static::saving(function (self $folder): void {
            $parentId = $folder->parent_id ? (int) $folder->parent_id : null;
            $name = trim((string) $folder->name);

            if ($folder->exists && ! $folder->canMoveToParent($parentId)) {
                throw ValidationException::withMessages([
                    'parent_id' => 'ظ„ط§ ظٹظ…ظƒظ† ط¬ط¹ظ„ ط§ظ„ظ…ط¬ظ„ط¯ ط§ظ„ط£ط¨ ظ†ظپط³ ط§ظ„ظ…ط¬ظ„ط¯ ط£ظˆ ط£ط­ط¯ ط£ط¨ظ†ط§ط¦ظ‡.',
                ]);
            }

            if ($name !== '' && static::nameExistsInLevel($name, $parentId, $folder->exists ? $folder->getKey() : null)) {
                throw ValidationException::withMessages([
                    'name' => 'ظٹظˆط¬ط¯ ظ…ط¬ظ„ط¯ ط¢ط®ط± ط¨ط§ظ„ط§ط³ظ… ظ†ظپط³ظ‡ ط¯ط§ط®ظ„ ظ‡ط°ط§ ط§ظ„ظ…ط³طھظˆظ‰.',
                ]);
            }
        });
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(static::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(static::class, 'parent_id')->orderBy('sort_order');
    }

    public function childrenRecursive(): HasMany
    {
        return $this->children()
            ->withCount('assets')
            ->with('childrenRecursive');
    }

    public function descendantIds(): array
    {
        return $this->collectDescendantIds()->all();
    }

    public function descendantAndSelfIds(): array
    {
        return $this->collectDescendantIds()
            ->prepend($this->getKey())
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    public function canMoveToParent(?int $parentId): bool
    {
        if ($parentId === null) {
            return true;
        }

        return ! in_array($parentId, $this->descendantAndSelfIds(), true);
    }

    public static function nameExistsInLevel(string $name, ?int $parentId = null, ?int $ignoreId = null): bool
    {
        return static::query()
            ->when(
                $parentId === null,
                fn ($query) => $query->whereNull('parent_id'),
                fn ($query) => $query->where('parent_id', $parentId),
            )
            ->when(
                filled($ignoreId),
                fn ($query) => $query->whereKeyNot($ignoreId),
            )
            ->whereRaw('LOWER(name) = ?', [mb_strtolower(trim($name))])
            ->exists();
    }

    public static function conflictingNamesForTargetParent(iterable $names, ?int $targetParentId = null, array $ignoreIds = []): array
    {
        $normalizedNames = collect($names)
            ->map(fn (mixed $name): string => mb_strtolower(trim((string) $name)))
            ->filter()
            ->unique()
            ->values();

        if ($normalizedNames->isEmpty()) {
            return [];
        }

        return static::query()
            ->when(
                $targetParentId === null,
                fn ($query) => $query->whereNull('parent_id'),
                fn ($query) => $query->where('parent_id', $targetParentId),
            )
            ->when(
                filled($ignoreIds),
                fn ($query) => $query->whereNotIn('id', $ignoreIds),
            )
            ->get(['name'])
            ->pluck('name')
            ->filter(fn (mixed $name): bool => $normalizedNames->contains(mb_strtolower(trim((string) $name))))
            ->unique()
            ->values()
            ->all();
    }

    public function assets(): HasMany
    {
        return $this->hasMany(MediaHub::mediaAssetModel(), 'folder_id');
    }

    protected static function generateUniqueSlug(string $name): string
    {
        $baseSlug = Str::slug(Str::limit($name, 120, '')) ?: 'media-folder';
        $slug = $baseSlug;
        $index = 1;

        while (static::query()->where('slug', $slug)->exists()) {
            $index++;
            $slug = "{$baseSlug}-{$index}";
        }

        return $slug;
    }

    protected function collectDescendantIds(): Collection
    {
        return $this->children()
            ->get()
            ->flatMap(function (self $child): array {
                return [
                    $child->getKey(),
                    ...$child->descendantIds(),
                ];
            })
            ->filter()
            ->map(fn (mixed $id): int => (int) $id)
            ->unique()
            ->values();
    }
}
