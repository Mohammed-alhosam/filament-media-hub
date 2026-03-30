<x-filament-panels::page>
    <style>
        .media-library-panel {
            overflow: hidden;
            border: 1px solid #e2e8f0;
            border-radius: 24px;
            background: #fff;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        }

        .media-panel-section {
            padding: 1.25rem 1.5rem;
        }

        .media-panel-section + .media-panel-section {
            border-top: 1px solid #e2e8f0;
        }

        .media-section-header {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .media-panel-title {
            margin: 0;
            font-size: 1.08rem;
            font-weight: 800;
            color: #0f172a;
        }

        .media-panel-subtitle {
            margin: 0.3rem 0 0;
            font-size: 0.84rem;
            color: #64748b;
        }

        .media-breadcrumbs {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.55rem;
            margin-bottom: 1rem;
        }

        .media-breadcrumb-separator {
            color: #94a3b8;
            font-size: 0.8rem;
            font-weight: 700;
        }

        .media-breadcrumb-link {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.45rem 0.8rem;
            border-radius: 999px;
            background: #f8fafc;
            color: #475569;
            font-size: 0.78rem;
            font-weight: 700;
            text-decoration: none;
            border: 1px solid #e2e8f0;
        }

        .media-summary-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .media-summary-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.45rem 0.8rem;
            border-radius: 999px;
            background: #f8fafc;
            color: #475569;
            font-size: 0.78rem;
            font-weight: 700;
            border: 1px solid #e2e8f0;
        }

        .media-toolbar-row {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            align-items: end;
        }

        .media-toolbar-form {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            gap: 0.75rem;
            flex: 1 1 64rem;
            min-width: 0;
        }

        .media-selection-actions {
            display: flex;
            align-items: end;
            gap: 0.5rem;
            flex-wrap: wrap;
            flex: 0 0 auto;
        }

        .media-field-group {
            display: grid;
            gap: 0.35rem;
        }

        .media-field-label {
            font-size: 0.74rem;
            font-weight: 800;
            color: #475569;
        }

        .media-input,
        .media-select {
            width: 100%;
            height: 2.9rem;
            padding: 0 0.9rem;
            border: 1px solid #cbd5e1;
            border-radius: 14px;
            background: #fff;
            color: #0f172a;
            font-size: 0.9rem;
        }

        .media-toolbar-actions {
            display: flex;
            align-items: end;
            gap: 0.5rem;
            flex-wrap: nowrap;
        }

        .media-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 2.9rem;
            padding: 0 1rem;
            border-radius: 14px;
            font-size: 0.85rem;
            font-weight: 800;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
            white-space: nowrap;
        }

        .media-btn-primary {
            background: #f59e0b;
            color: #fff;
        }

        .media-btn-secondary {
            background: #fff;
            color: #475569;
            border-color: #cbd5e1;
        }

        .media-btn-danger {
            background: #fff1f2;
            color: #be123c;
            border-color: #fecdd3;
        }

        .media-browser-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1rem;
        }

        .media-folder-card-shell {
            position: relative;
        }

        .media-folder-card {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 1rem 1.1rem;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            background: #fff;
            color: #0f172a;
            text-decoration: none;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
            transition: transform 160ms ease, box-shadow 160ms ease, border-color 160ms ease;
            min-height: 9rem;
        }

        .media-folder-card:hover {
            transform: translateY(-2px);
            border-color: #f59e0b;
            box-shadow: 0 18px 38px rgba(15, 23, 42, 0.14);
        }

        .media-folder-card-main {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            min-width: 0;
        }

        .media-folder-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 3rem;
            height: 3rem;
            border-radius: 18px;
            background: #fff8e6;
            color: #9a6700;
            flex-shrink: 0;
        }

        .media-folder-name {
            display: block;
            font-size: 0.92rem;
            font-weight: 800;
            line-height: 1.3;
        }

        .media-folder-meta {
            display: block;
            margin-top: 0.25rem;
            font-size: 0.76rem;
            color: #64748b;
        }

        .media-folder-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 2rem;
            height: 1.65rem;
            padding: 0 0.55rem;
            border-radius: 999px;
            background: #e2e8f0;
            color: #475569;
            font-size: 0.75rem;
            font-weight: 800;
            flex-shrink: 0;
        }

        .media-folder-actions {
            position: absolute;
            top: 0.7rem;
            left: 0.7rem;
            z-index: 5;
            display: flex;
            gap: 0.4rem;
            opacity: 0;
            pointer-events: auto;
            transition: opacity 160ms ease;
        }

        .media-folder-card-shell:hover .media-folder-actions {
            opacity: 1;
        }

        .media-folder-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2rem;
            height: 2rem;
            border: 0;
            border-radius: 999px;
            background: rgba(15, 23, 42, 0.78);
            color: #fff;
            cursor: pointer;
            text-decoration: none;
        }

        .media-folder-action.is-danger {
            background: rgba(220, 38, 38, 0.88);
        }

        .media-folder-action.is-success {
            background: rgba(22, 163, 74, 0.88);
        }

        .media-asset-card {
            position: relative;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
            transition: transform 180ms ease, box-shadow 180ms ease, border-color 180ms ease;
        }

        .media-asset-card:hover {
            transform: translateY(-2px);
            border-color: #f59e0b;
            box-shadow: 0 18px 38px rgba(15, 23, 42, 0.14);
        }

        .media-asset-thumb-link {
            display: block;
        }

        .media-asset-thumb {
            position: relative;
            aspect-ratio: 1 / 1;
            overflow: hidden;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        }

        .media-asset-thumb img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 220ms ease;
        }

        .media-asset-card:hover .media-asset-thumb img {
            transform: scale(1.05);
        }

        .media-asset-fallback {
            display: flex;
            width: 100%;
            height: 100%;
            align-items: center;
            justify-content: center;
            color: #64748b;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        }

        .media-asset-fallback-inner {
            text-align: center;
        }

        .media-asset-fallback-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 3.25rem;
            height: 3.25rem;
            margin-bottom: 0.75rem;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
        }

        .media-asset-fallback-ext {
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .media-asset-overlay {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            gap: 0.75rem;
            padding: 0.9rem;
            color: #fff;
            background: linear-gradient(180deg, rgba(15, 23, 42, 0.02) 0%, rgba(15, 23, 42, 0.72) 65%, rgba(15, 23, 42, 0.9) 100%);
            opacity: 0;
            transition: opacity 180ms ease;
        }

        .media-asset-card:hover .media-asset-overlay,
        .media-asset-card:focus-within .media-asset-overlay {
            opacity: 1;
        }

        .media-asset-overlay-badges {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            margin-top: auto;
        }

        .media-asset-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 1.65rem;
            padding: 0 0.6rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.18);
            color: #fff;
            font-size: 0.68rem;
            font-weight: 800;
            letter-spacing: 0.02em;
            backdrop-filter: blur(6px);
        }

        .media-asset-overlay-title {
            margin: 0;
            font-size: 0.92rem;
            font-weight: 800;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .media-asset-overlay-meta {
            display: grid;
            gap: 0.3rem;
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.92);
        }

        .media-asset-overlay-meta span {
            display: block;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .media-asset-select,
        .media-asset-action {
            position: absolute;
            top: 0.75rem;
            z-index: 2;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2rem;
            height: 2rem;
            border-radius: 999px;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.12);
        }

        .media-asset-select {
            right: 0.75rem;
            background: rgba(255, 255, 255, 0.9);
        }

        .media-asset-select input {
            width: 1rem;
            height: 1rem;
            cursor: pointer;
        }

        .media-asset-action {
            left: 0.75rem;
            border: 0;
            color: #fff;
            cursor: pointer;
            opacity: 0;
            transition: opacity 160ms ease;
        }

        .media-asset-action.is-danger {
            background: rgba(220, 38, 38, 0.92);
        }

        .media-asset-action.is-success {
            background: rgba(22, 163, 74, 0.92);
        }

        .media-asset-card:hover .media-asset-action,
        .media-asset-card:focus-within .media-asset-action {
            opacity: 1;
        }

        .media-library-empty {
            padding: 3rem 1.5rem;
            border: 1px dashed #cbd5e1;
            border-radius: 20px;
            text-align: center;
            color: #64748b;
            background: #f8fafc;
        }

        .media-library-pagination {
            margin-top: 1.5rem;
        }

        .media-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            padding-top: 1rem;
            border-top: 1px solid #e2e8f0;
        }

        .media-pagination-summary {
            font-size: 0.82rem;
            color: #64748b;
            font-weight: 700;
        }

        .media-pagination-links {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .media-page-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 2.5rem;
            height: 2.5rem;
            padding: 0 0.8rem;
            border-radius: 14px;
            border: 1px solid #cbd5e1;
            background: #fff;
            color: #334155;
            text-decoration: none;
            font-size: 0.84rem;
            font-weight: 800;
        }

        .media-page-link.is-active {
            background: #f59e0b;
            border-color: #f59e0b;
            color: #fff;
        }

        .media-page-link.is-disabled {
            opacity: 0.45;
            pointer-events: none;
        }

        @media (min-width: 1400px) {
            .media-toolbar-row {
                flex-wrap: nowrap;
            }

            .media-selection-actions {
                justify-content: flex-end;
            }
        }

        @media (max-width: 1400px) {
            .media-toolbar-form {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }

        @media (max-width: 1200px) {
            .media-browser-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            .media-section-header {
                flex-direction: column;
                align-items: start;
            }

            .media-toolbar-form {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .media-browser-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 520px) {
            .media-toolbar-form,
            .media-browser-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="media-library-panel">
        <div class="media-panel-section">
            <div class="media-section-header">
                <div>
                    <h2 class="media-panel-title">
                        @if ($isTrashView)
                            ط·آ³ط¸â€‍ط·آ© ط·آ§ط¸â€‍ط¸â€¦ط·آ­ط·آ°ط¸ث†ط¸ظ¾ط·آ§ط·ع¾
                        @elseif ($activeFolderId === -1)
                            ط·ط›ط¸ظ¹ط·آ± ط¸â€¦ط·آµط¸â€ ط¸ظ¾
                        @elseif ($activeFolder)
                            {{ $activeFolder->name }}
                        @else
                            ط¸â€¦ط¸ئ’ط·ع¾ط·آ¨ط·آ© ط·آ§ط¸â€‍ط¸ث†ط·آ³ط·آ§ط·آ¦ط·آ·
                        @endif
                    </h2>
                    <p class="media-panel-subtitle">
                        @if ($isTrashView)
                            ط¸ظ¹ط·آ¹ط·آ±ط·آ¶ ط·آ§ط¸â€‍ط·آ¹ط¸â€ ط·آ§ط·آµط·آ± ط·آ§ط¸â€‍ط¸â€¦ط·آ­ط·آ°ط¸ث†ط¸ظ¾ط·آ© ط¸â€¦ط·آ¹ ط·آ¥ط¸â€¦ط¸ئ’ط·آ§ط¸â€ ط¸ظ¹ط·آ© ط·آ§ط¸â€‍ط·آ§ط·آ³ط·ع¾ط·آ¹ط·آ§ط·آ¯ط·آ© ط·آ¯ط¸ث†ط¸â€  ط·آ­ط·آ°ط¸ظ¾ ط¸â€ ط¸â€،ط·آ§ط·آ¦ط¸ظ¹.
                        @else
                            ط¸ظ¹ط·آ¹ط·آ±ط·آ¶ ط·آ§ط¸â€‍ط¸â€¦ط·آ­ط·ع¾ط¸ث†ط¸â€° ط·آ§ط¸â€‍ط¸â€¦ط·آ¬ط¸â€‍ط·آ¯ط·آ§ط·ع¾ ط·آ£ط¸ث†ط¸â€‍ط¸â€¹ط·آ§ ط·آ«ط¸â€¦ ط·آ§ط¸â€‍ط¸â€¦ط¸â€‍ط¸ظ¾ط·آ§ط·ع¾ ط·آ¯ط·آ§ط·آ®ط¸â€‍ ط·آ§ط¸â€‍ط¸â€¦ط·آ³ط·ع¾ط¸ث†ط¸â€° ط·آ§ط¸â€‍ط·آ­ط·آ§ط¸â€‍ط¸ظ¹.
                        @endif
                    </p>
                </div>

                <div class="media-summary-pills">
                    @if ($isTrashView)
                        <span class="media-summary-pill">ط¸â€¦ط¸â€‍ط¸ظ¾ط·آ§ط·ع¾ ط¸â€¦ط·آ­ط·آ°ط¸ث†ط¸ظ¾ط·آ© {{ $allAssetsCount }}</span>
                        <span class="media-summary-pill">ط¸â€¦ط·آ¬ط¸â€‍ط·آ¯ط·آ§ط·ع¾ ط¸â€¦ط·آ­ط·آ°ط¸ث†ط¸ظ¾ط·آ© {{ $uncategorizedAssetsCount }}</span>
                    @else
                        <span class="media-summary-pill">ط¸ئ’ط¸â€‍ ط·آ§ط¸â€‍ط¸â€¦ط¸â€‍ط¸ظ¾ط·آ§ط·ع¾ {{ $allAssetsCount }}</span>
                        <span class="media-summary-pill">ط·ط›ط¸ظ¹ط·آ± ط¸â€¦ط·آµط¸â€ ط¸ظ¾ {{ $uncategorizedAssetsCount }}</span>
                    @endif

                    @if (! $isTrashView && $selectedAssetsCount)
                        <span class="media-summary-pill">ط¸â€¦ط·آ­ط·آ¯ط·آ¯ {{ $selectedAssetsCount }}</span>
                    @endif
                </div>
            </div>

            <div class="media-breadcrumbs">
                @foreach ($breadcrumbs as $breadcrumb)
                    @if (! $loop->first)
                        <span class="media-breadcrumb-separator">/</span>
                    @endif

                    <a href="{{ $breadcrumb['url'] }}" class="media-breadcrumb-link">{{ $breadcrumb['label'] }}</a>
                @endforeach
            </div>

            <div class="media-toolbar-row">
                <form method="GET" action="{{ $this->getLibraryUrl(['mediaPage' => null]) }}" class="media-toolbar-form">
                    @if ($activeFolderId !== null)
                        <input type="hidden" name="folder" value="{{ $activeFolderId }}">
                    @endif

                    @if ($isTrashView)
                        <input type="hidden" name="scope" value="trash">
                    @endif

                    <label class="media-field-group">
                        <span class="media-field-label">ط·آ¨ط·آ­ط·آ«</span>
                        <input id="q" name="q" type="search" value="{{ $search }}" placeholder="ط·آ¨ط·آ­ط·آ« ط¸ظ¾ط¸ظ¹ ط·آ§ط¸â€‍ط¸â€¦ط¸â€‍ط¸ظ¾ط·آ§ط·ع¾ ط¸ث†ط·آ§ط¸â€‍ط¸â€¦ط·آ¬ط¸â€‍ط·آ¯ط·آ§ط·ع¾" class="media-input">
                    </label>

                    <label class="media-field-group">
                        <span class="media-field-label">ط·آ§ط¸â€‍ط¸â€ ط¸ث†ط·آ¹</span>
                        <select id="type" name="type" class="media-select">
                            @foreach ($typeOptions as $value => $label)
                                <option value="{{ $value }}" @selected(($selectedType ?? '') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="media-field-group">
                        <span class="media-field-label">ط·آ§ط¸â€‍ط¸ظ¾ط·آ±ط·آ²</span>
                        <select id="sort" name="sort" class="media-select">
                            @foreach ($sortOptions as $value => $label)
                                <option value="{{ $value }}" @selected($selectedSort === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="media-field-group">
                        <span class="media-field-label">ط¸â€¦ط¸â€  ط·ع¾ط·آ§ط·آ±ط¸ظ¹ط·آ®</span>
                        <input type="date" name="date_from" value="{{ $dateFrom }}" class="media-input">
                    </label>

                    <label class="media-field-group">
                        <span class="media-field-label">ط·آ¥ط¸â€‍ط¸â€° ط·ع¾ط·آ§ط·آ±ط¸ظ¹ط·آ®</span>
                        <input type="date" name="date_to" value="{{ $dateTo }}" class="media-input">
                    </label>

                    <label class="media-field-group">
                        <span class="media-field-label">ط·آ¹ط·آ¯ط·آ¯ ط·آ§ط¸â€‍ط·آ¹ط¸â€ ط·آ§ط·آµط·آ±</span>
                        <select id="perPage" name="perPage" class="media-select">
                            @foreach ([24, 48, 96] as $option)
                                <option value="{{ $option }}" @selected($perPage === $option)>{{ $option }} / ط·آµط¸ظ¾ط·آ­ط·آ©</option>
                            @endforeach
                        </select>
                    </label>

                    <div class="media-toolbar-actions">
                        <button type="submit" class="media-btn media-btn-primary">ط·ع¾ط·آ·ط·آ¨ط¸ظ¹ط¸â€ڑ</button>

                        @if ($search || $selectedType || $selectedSort !== 'date_desc' || $dateFrom || $dateTo || $activeFolderId !== null || $isTrashView)
                            <a
                                href="{{ $this->getLibraryUrl([
                                    'scope' => $isTrashView ? 'trash' : null,
                                    'folder' => null,
                                    'q' => null,
                                    'type' => null,
                                    'sort' => null,
                                    'date_from' => null,
                                    'date_to' => null,
                                    'mediaPage' => null,
                                ]) }}"
                                class="media-btn media-btn-secondary"
                            >
                                ط·ع¾ط·آµط¸ظ¾ط¸ظ¹ط·آ±
                            </a>
                        @endif
                    </div>
                </form>

                @if (! $isTrashView && $selectedAssetsCount)
                    <div class="media-selection-actions">
                        @if ($visibleAssetIds)
                            <button
                                type="button"
                                class="media-btn media-btn-secondary"
                                wire:click='selectAllVisibleAssets(@json($visibleAssetIds))'
                            >
                                ط·ع¾ط·آ­ط·آ¯ط¸ظ¹ط·آ¯ ط¸ئ’ط¸â€‍ ط·آ§ط¸â€‍ط¸â€¦ط¸â€‍ط¸ظ¾ط·آ§ط·ع¾ ط·آ§ط¸â€‍ط·آ¸ط·آ§ط¸â€،ط·آ±ط·آ©
                            </button>
                        @endif

                        <button type="button" class="media-btn media-btn-secondary" wire:click="clearSelection">
                            ط·آ¥ط¸â€‍ط·ط›ط·آ§ط·طŒ ط·آ§ط¸â€‍ط·ع¾ط·آ­ط·آ¯ط¸ظ¹ط·آ¯
                        </button>

                        <button
                            type="button"
                            class="media-btn media-btn-danger"
                            wire:click="deleteSelectedAssets"
                            wire:confirm="ط¸â€،ط¸â€‍ ط·ع¾ط·آ±ط¸ظ¹ط·آ¯ ط¸â€ ط¸â€ڑط¸â€‍ ط·آ§ط¸â€‍ط¸â€¦ط¸â€‍ط¸ظ¾ط·آ§ط·ع¾ ط·آ§ط¸â€‍ط¸â€¦ط·آ­ط·آ¯ط·آ¯ط·آ© ط·آ¥ط¸â€‍ط¸â€° ط·آ³ط¸â€‍ط·آ© ط·آ§ط¸â€‍ط¸â€¦ط·آ­ط·آ°ط¸ث†ط¸ظ¾ط·آ§ط·ع¾ط·ع؛"
                        >
                            ط·آ­ط·آ°ط¸ظ¾ ط·آ§ط¸â€‍ط¸â€¦ط·آ­ط·آ¯ط·آ¯
                        </button>
                    </div>
                @endif
            </div>
        </div>

        <div class="media-panel-section">
            @if ($folders->isNotEmpty() || $assets->count())
                <div class="media-browser-grid">
                    @foreach ($folders as $folder)
                        @include('filament-media-hub::resources.media-assets.components.folder-grid-card', [
                            'folder' => $folder,
                            'isTrashView' => $isTrashView,
                        ])
                    @endforeach

                    @foreach ($assets as $asset)
                        @include('filament-media-hub::resources.media-assets.components.asset-grid-card', [
                            'asset' => $asset,
                            'isTrashView' => $isTrashView,
                        ])
                    @endforeach
                </div>

                <div class="media-library-pagination">
                    @if ($assets->hasPages())
                        @php
                            $currentPage = $assets->currentPage();
                            $lastPage = $assets->lastPage();
                            $startPage = max(1, $currentPage - 2);
                            $endPage = min($lastPage, $currentPage + 2);
                        @endphp

                        <div class="media-pagination">
                            <div class="media-pagination-summary">
                                ط·آ¹ط·آ±ط·آ¶ {{ $assets->firstItem() ?? 0 }} ط·آ¥ط¸â€‍ط¸â€° {{ $assets->lastItem() ?? 0 }} ط¸â€¦ط¸â€  {{ $assets->total() }} ط·آ¹ط¸â€ ط·آµط·آ±
                            </div>

                            <div class="media-pagination-links">
                                <a
                                    href="{{ $this->getLibraryUrl(['mediaPage' => $currentPage - 1]) }}"
                                    class="media-page-link {{ $assets->onFirstPage() ? 'is-disabled' : '' }}"
                                >
                                    ط·آ§ط¸â€‍ط·آ³ط·آ§ط·آ¨ط¸â€ڑ
                                </a>

                                @for ($page = $startPage; $page <= $endPage; $page++)
                                    <a
                                        href="{{ $this->getLibraryUrl(['mediaPage' => $page]) }}"
                                        class="media-page-link {{ $page === $currentPage ? 'is-active' : '' }}"
                                    >
                                        {{ $page }}
                                    </a>
                                @endfor

                                <a
                                    href="{{ $this->getLibraryUrl(['mediaPage' => $currentPage + 1]) }}"
                                    class="media-page-link {{ $assets->hasMorePages() ? '' : 'is-disabled' }}"
                                >
                                    ط·آ§ط¸â€‍ط·ع¾ط·آ§ط¸â€‍ط¸ظ¹
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            @else
                <div class="media-library-empty">
                    <p>
                        @if ($isTrashView)
                            ط¸â€‍ط·آ§ ط·ع¾ط¸ث†ط·آ¬ط·آ¯ ط·آ¹ط¸â€ ط·آ§ط·آµط·آ± ط·آ¯ط·آ§ط·آ®ط¸â€‍ ط·آ³ط¸â€‍ط·آ© ط·آ§ط¸â€‍ط¸â€¦ط·آ­ط·آ°ط¸ث†ط¸ظ¾ط·آ§ط·ع¾ ط·آ­ط·آ§ط¸â€‍ط¸ظ¹ط¸â€¹ط·آ§.
                        @else
                            ط¸â€‍ط·آ§ ط·ع¾ط¸ث†ط·آ¬ط·آ¯ ط·آ¹ط¸â€ ط·آ§ط·آµط·آ± ط¸â€¦ط·آ·ط·آ§ط·آ¨ط¸â€ڑط·آ© ط·آ¶ط¸â€¦ط¸â€  ط¸â€،ط·آ°ط·آ§ ط·آ§ط¸â€‍ط·آ¹ط·آ±ط·آ¶.
                        @endif
                    </p>
                </div>
            @endif
        </div>
    </div>

    <x-filament-actions::modals />
</x-filament-panels::page>

