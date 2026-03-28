<?php

namespace Ministry\FilamentMediaHub\Filament\Plugins;

use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\Support\Assets\Css;

class FilamentMediaHubPlugin implements Plugin
{
    public static function make(): static
    {
        return app(static::class);
    }

    public function getId(): string
    {
        return 'filament-media-hub';
    }

    public function register(Panel $panel): void
    {
        $panel->assets([
            Css::make('filament-media-hub-package', __DIR__ . '/../../../resources/css/filament-media-hub.css'),
        ], package: 'ministry/filament-media-hub');
    }

    public function boot(Panel $panel): void
    {
        //
    }
}




