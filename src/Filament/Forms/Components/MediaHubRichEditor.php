<?php

namespace Ministry\FilamentMediaHub\Filament\Forms\Components;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\RichEditor\RichEditorTool;
use Filament\Support\Icons\Heroicon;
use Ministry\FilamentMediaHub\Filament\Forms\Components\Actions\InsertMediaAssetImageAction;

class MediaHubRichEditor extends RichEditor
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->json();

        $this->registerActions([
            InsertMediaAssetImageAction::make(),
        ]);

        $this->tools([
            RichEditorTool::make('mediaAssetImage')
                ->label('صورة من المكتبة')
                ->action(arguments: '{ alt: $getEditor().getAttributes(\'image\')?.alt, id: $getEditor().getAttributes(\'image\')?.id, src: $getEditor().getAttributes(\'image\')?.src }')
                ->activeKey('image')
                ->icon(Heroicon::Photo)
                ->iconAlias('forms:components.rich-editor.toolbar.attach-files'),
        ]);

        $this->toolbarButtons([
            ['bold', 'italic', 'underline', 'strike', 'link'],
            ['h2', 'h3'],
            ['alignStart', 'alignCenter', 'alignEnd'],
            ['blockquote', 'codeBlock', 'bulletList', 'orderedList'],
            ['table', 'mediaAssetImage'],
            ['undo', 'redo'],
        ]);
    }
}
