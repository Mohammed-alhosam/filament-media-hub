<?php

namespace Ministry\FilamentMediaHub;

use Ministry\FilamentMediaHub\Commands\MediaHubDoctorCommand;
use Ministry\FilamentMediaHub\Contracts\MediaAssetRepositoryInterface;
use Ministry\FilamentMediaHub\Repositories\EloquentMediaAssetRepository;
use Ministry\FilamentMediaHub\Models\MediaAsset;
use Ministry\FilamentMediaHub\Models\MediaFolder;
use Ministry\FilamentMediaHub\Models\MediaUsage;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;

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
        $this->loadMigrationsFrom($this->getPackageBaseDir() . '/database/migrations');
        $this->loadViewsFrom($this->getPackageBaseDir() . '/resources/views', 'filament-media-hub');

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
}




