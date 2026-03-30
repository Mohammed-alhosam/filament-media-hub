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
