<?php

namespace Ministry\FilamentMediaHub\Filament\Components;

use Closure;
use Filament\Forms\Components\Field;

class MediaHubPicker extends Field
{
    protected string $view = 'filament-media-hub::components.media-hub-picker';

    protected string | Closure | null $pickerLabel = null;

    protected string | Closure | null $usageContext = null;

    /**
     * @var array<int, string> | Closure
     */
    protected array | Closure $pickerTypes = ['image'];

    protected bool | Closure $isMultiplePicker = false;

    protected string | Closure | null $uploadField = null;

    protected bool | Closure $isLibraryOnly = false;

    public static function featured(
        string $name = 'featured_media_asset_id',
        string $label = 'الصورة الرئيسية',
    ): static {
        return static::make($name)
            ->label($label)
            ->pickerLabel($label)
            ->image()
            ->single()
            ->libraryOnly()
            ->context('featured');
    }

    public static function gallery(
        string $name = 'gallery_media_asset_ids',
        string $label = 'معرض الصور',
    ): static {
        return static::make($name)
            ->label($label)
            ->pickerLabel($label)
            ->image()
            ->multiple()
            ->libraryOnly()
            ->context('gallery');
    }

    public static function documents(
        string $name = 'document_media_asset_ids',
        string $label = 'المرفقات',
    ): static {
        return static::make($name)
            ->label($label)
            ->pickerLabel($label)
            ->document()
            ->multiple()
            ->libraryOnly()
            ->context('documents');
    }

    public function pickerLabel(string | Closure | null $label): static
    {
        $this->pickerLabel = $label;

        return $this;
    }

    /**
     * @param  array<int, string> | Closure  $types
     */
    public function pickerTypes(array | Closure $types): static
    {
        $this->pickerTypes = $types;

        return $this;
    }

    public function image(): static
    {
        return $this->pickerTypes(['image']);
    }

    public function video(): static
    {
        return $this->pickerTypes(['video']);
    }

    public function document(): static
    {
        return $this->pickerTypes(['document']);
    }

    public function multiple(bool | Closure $condition = true): static
    {
        $this->isMultiplePicker = $condition;

        return $this;
    }

    public function single(): static
    {
        $this->isMultiplePicker = false;

        return $this;
    }

    public function uploadField(string | Closure | null $name): static
    {
        $this->uploadField = $name;

        return $this;
    }

    public function libraryOnly(bool | Closure $condition = true): static
    {
        $this->isLibraryOnly = $condition;

        return $this;
    }

    public function context(string | Closure | null $context): static
    {
        $this->usageContext = $context;

        return $this;
    }

    public function getPickerLabel(): string
    {
        return (string) ($this->evaluate($this->pickerLabel) ?: $this->getLabel() ?: $this->getName());
    }

    /**
     * @return array<int, string>
     */
    public function getPickerTypes(): array
    {
        return array_values(array_filter($this->evaluate($this->pickerTypes) ?: []));
    }

    public function isMultiplePicker(): bool
    {
        return (bool) $this->evaluate($this->isMultiplePicker);
    }

    public function getUploadField(): ?string
    {
        return $this->evaluate($this->uploadField);
    }

    public function isLibraryOnly(): bool
    {
        return (bool) $this->evaluate($this->isLibraryOnly);
    }

    public function getUsageContext(): ?string
    {
        return $this->evaluate($this->usageContext);
    }
}
