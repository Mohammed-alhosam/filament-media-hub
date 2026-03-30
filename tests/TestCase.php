<?php

namespace Alhosam\FilamentMediaHub\Tests;

use Alhosam\FilamentMediaHub\FilamentMediaHubServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            FilamentMediaHubServiceProvider::class,
        ];
    }

    protected function getEnvironmentSetUp($app): void
    {
        $app['config']->set(
            'filament-media-hub',
            require dirname(__DIR__).'/config/filament-media-hub.php',
        );
    }
}
