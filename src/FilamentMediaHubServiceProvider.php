<?php

namespace Alhosam\FilamentMediaHub;

use Alhosam\FilamentMediaHub\Commands\MediaHubDoctorCommand;
use Alhosam\FilamentMediaHub\Contracts\MediaAssetRepositoryInterface;
use Alhosam\FilamentMediaHub\Models\MediaAsset;
use Alhosam\FilamentMediaHub\Models\MediaFolder;
use Alhosam\FilamentMediaHub\Models\MediaUsage;
use Alhosam\FilamentMediaHub\Repositories\EloquentMediaAssetRepository;
use Illuminate\Database\Eloquent\Relations\Relation;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class FilamentMediaHubServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('filament-media-hub')
            ->hasConfigFile()
            ->hasViews()
            ->hasMigrations()
            ->hasCommand(MediaHubDoctorCommand::class);
    }

    public function packageRegistered(): void
    {
        $this->app->bind(MediaAssetRepositoryInterface::class, EloquentMediaAssetRepository::class);
    }

    public function packageBooted(): void
    {
        $this->loadMigrationsFrom($this->getPackageBaseDir().'/database/migrations');
        $this->loadViewsFrom($this->getPackageBaseDir().'/resources/views', 'filament-media-hub');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                $this->getPackageBaseDir().'/config/filament-media-hub.php' => config_path('filament-media-hub.php'),
            ], 'filament-media-hub-config');

            $this->publishes($this->migrationPublishPaths(), 'filament-media-hub-migrations');
        }

        Relation::morphMap([
            'media-asset-package' => MediaAsset::class,
            'media-folder-package' => MediaFolder::class,
            'media-usage-package' => MediaUsage::class,
        ], merge: true);
    }

    protected function getPackageBaseDir(): string
    {
        return dirname(__DIR__);
    }

    protected function migrationPublishPaths(): array
    {
        return collect(glob($this->getPackageBaseDir().'/database/migrations/*.php') ?: [])
            ->mapWithKeys(fn (string $path): array => [
                $path => database_path('migrations/'.basename($path)),
            ])
            ->all();
    }
}
