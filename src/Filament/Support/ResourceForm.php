<?php

namespace Alhosam\FilamentMediaHub\Filament\Support;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;

class ResourceForm
{
    public static function translatable(string $name, string $label, bool $required = false): Grid
    {
        $isLongText = self::isLongTextField($name);

        return Grid::make(2)
            ->schema([
                self::translationField(
                    name: "{$name}.ar",
                    label: "{$label} (ط§ظ„ط¹ط±ط¨ظٹط©)",
                    required: $required,
                    longText: $isLongText,
                ),
                self::translationField(
                    name: "{$name}.en",
                    label: "{$label} (English)",
                    required: false,
                    longText: $isLongText,
                ),
            ])
            ->columnSpanFull();
    }

    protected static function translationField(
        string $name,
        string $label,
        bool $required,
        bool $longText,
    ): TextInput|Textarea {
        if ($longText) {
            return Textarea::make($name)
                ->label($label)
                ->rows(4)
                ->required($required);
        }

        return TextInput::make($name)
            ->label($label)
            ->required($required)
            ->maxLength(255);
    }

    protected static function isLongTextField(string $name): bool
    {
        return str_contains($name, 'excerpt')
            || str_contains($name, 'description')
            || str_contains($name, 'summary')
            || str_contains($name, 'content')
            || str_contains($name, 'bio');
    }
}
