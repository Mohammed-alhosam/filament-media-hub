<?php

namespace Alhosam\FilamentMediaHub\Tests\Feature;

use Alhosam\FilamentMediaHub\FilamentMediaHubServiceProvider;
use Alhosam\FilamentMediaHub\Tests\TestCase;

class PackageBootTest extends TestCase
{
    public function test_package_service_provider_is_loaded(): void
    {
        $this->assertNotNull($this->app->getProvider(FilamentMediaHubServiceProvider::class));
    }

    public function test_package_config_is_available(): void
    {
        $this->assertSame('public', config('filament-media-hub.disk'));
    }
}
