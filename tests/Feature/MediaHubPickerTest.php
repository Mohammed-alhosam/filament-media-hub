<?php

namespace Alhosam\FilamentMediaHub\Tests\Feature;

use Alhosam\FilamentMediaHub\Filament\Components\MediaHubPicker;
use Alhosam\FilamentMediaHub\Filament\Plugins\FilamentMediaHubPlugin;
use Alhosam\FilamentMediaHub\Tests\TestCase;
use Filament\Panel;

class MediaHubPickerTest extends TestCase
{
    public function test_named_constructors_apply_expected_defaults(): void
    {
        $featured = MediaHubPicker::featured();
        $gallery = MediaHubPicker::gallery();
        $documents = MediaHubPicker::documents();

        $this->assertSame('featured_media_asset_id', $featured->getName());
        $this->assertSame(['image'], $featured->getPickerTypes());
        $this->assertFalse($featured->isMultiplePicker());
        $this->assertTrue($featured->isLibraryOnly());
        $this->assertSame('featured', $featured->getUsageContext());

        $this->assertSame('gallery_media_asset_ids', $gallery->getName());
        $this->assertSame(['image'], $gallery->getPickerTypes());
        $this->assertTrue($gallery->isMultiplePicker());
        $this->assertSame('gallery', $gallery->getUsageContext());

        $this->assertSame('document_media_asset_ids', $documents->getName());
        $this->assertSame(['document'], $documents->getPickerTypes());
        $this->assertTrue($documents->isMultiplePicker());
        $this->assertSame('documents', $documents->getUsageContext());
    }

    public function test_plugin_registers_expected_id(): void
    {
        $plugin = FilamentMediaHubPlugin::make();

        $this->assertSame('filament-media-hub', $plugin->getId());

        $panel = Panel::make();

        $plugin->register($panel);

        $this->assertTrue(true);
    }
}
