<div data-folder-browser class="mb-6 space-y-4">
    <div class="rounded-3xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-semibold text-slate-900">مجلدات مكتبة الوسائط</h2>
                <p class="mt-1 text-sm text-slate-500">اختر مجلدًا لتصفية الملفات بسرعة، أو اعرض جميع العناصر مرة واحدة.</p>
            </div>

            <div class="rounded-2xl bg-slate-50 px-4 py-2 text-xs text-slate-500">
                ملفات خارج المجلدات: <span class="font-semibold text-slate-800">{{ $uncategorizedAssetsCount }}</span>
            </div>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <button
                type="button"
                wire:click="selectFolder"
                class="inline-flex items-center justify-between gap-3 rounded-2xl border px-4 py-4 text-right transition {{ blank($activeFolderId) ? 'border-primary-300 bg-primary-50 text-primary-700 shadow-sm' : 'border-slate-200 bg-white text-slate-700 hover:border-primary-200 hover:bg-slate-50' }}"
            >
                <span class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl {{ blank($activeFolderId) ? 'bg-primary-100 text-primary-700' : 'bg-slate-100 text-slate-600' }}">
                        <x-filament::icon icon="heroicon-o-squares-2x2" class="h-5 w-5" />
                    </span>
                    <span>
                        <span class="block text-sm font-semibold">جميع الوسائط</span>
                        <span class="mt-1 block text-xs opacity-80">كل الملفات بدون استثناء</span>
                    </span>
                </span>

                <span class="rounded-full bg-white/80 px-2.5 py-1 text-xs font-semibold">
                    {{ $allAssetsCount }}
                </span>
            </button>

            @foreach ($folders as $folder)
                <button
                    type="button"
                    wire:click="selectFolder({{ $folder->getKey() }})"
                    class="inline-flex items-center justify-between gap-3 rounded-2xl border px-4 py-4 text-right transition {{ (string) $activeFolderId === (string) $folder->getKey() ? 'border-primary-300 bg-primary-50 text-primary-700 shadow-sm' : 'border-slate-200 bg-white text-slate-700 hover:border-primary-200 hover:bg-slate-50' }}"
                >
                    <span class="flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl {{ (string) $activeFolderId === (string) $folder->getKey() ? 'bg-primary-100 text-primary-700' : 'bg-amber-50 text-amber-600' }}">
                            <x-filament::icon icon="heroicon-o-folder" class="h-5 w-5" />
                        </span>

                        <span class="min-w-0">
                            <span class="block truncate text-sm font-semibold">{{ $folder->name }}</span>
                            <span class="mt-1 block truncate text-xs opacity-80">
                                {{ $folder->assets_count > 0 ? 'يحتوي على ملفات جاهزة للاستخدام' : 'مجلد فارغ حاليًا' }}
                            </span>
                        </span>
                    </span>

                    <span class="rounded-full bg-white/80 px-2.5 py-1 text-xs font-semibold">
                        {{ $folder->assets_count }}
                    </span>
                </button>
            @endforeach
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-dashed border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600">
        <div>
            @if (filled($activeFolderId))
                <span class="font-medium text-slate-800">يتم الآن عرض ملفات المجلد المحدد فقط.</span>
            @else
                <span class="font-medium text-slate-800">يتم الآن عرض جميع ملفات المكتبة.</span>
            @endif
        </div>

        <div class="text-xs text-slate-500">
            يمكنك استخدام البحث والفلاتر مع المجلد المحدد لنتائج أدق.
        </div>
    </div>
</div>

