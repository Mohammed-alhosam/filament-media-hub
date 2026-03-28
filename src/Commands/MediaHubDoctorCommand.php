<?php

namespace Ministry\FilamentMediaHub\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;
use Ministry\FilamentMediaHub\Filament\Plugins\FilamentMediaHubPlugin;

class MediaHubDoctorCommand extends Command
{
    protected $signature = 'media-hub:doctor';

    protected $description = 'Validate the core Filament Media Hub installation state.';

    public function handle(): int
    {
        $checks = [
            'config_loaded' => config('filament-media-hub.disk') !== null,
            'plugin_class_available' => class_exists(FilamentMediaHubPlugin::class),
            'media_assets_table' => Schema::hasTable('media_assets'),
            'media_folders_table' => Schema::hasTable('media_folders'),
            'media_usages_table' => Schema::hasTable('media_usages'),
            'published_css_asset' => is_file(public_path('css/ministry/filament-media-hub/filament-media-hub-package.css')),
        ];

        $this->table(
            ['Check', 'Status'],
            collect($checks)
                ->map(fn (bool $passed, string $key): array => [
                    $key,
                    $passed ? 'OK' : 'MISSING',
                ])
                ->values()
                ->all(),
        );

        $failed = collect($checks)->filter(fn (bool $passed): bool => ! $passed);

        if ($failed->isNotEmpty()) {
            $this->error('Filament Media Hub has missing installation requirements.');

            return self::FAILURE;
        }

        $this->info('Filament Media Hub installation looks healthy.');

        return self::SUCCESS;
    }
}
