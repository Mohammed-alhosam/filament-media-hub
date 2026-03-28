<?php

namespace Ministry\FilamentMediaHub\Filament\Resources\MediaFolders\Pages;

use Ministry\FilamentMediaHub\Filament\Resources\MediaFolders\MediaFolderResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMediaFolders extends ListRecords
{
    protected static string $resource = MediaFolderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}





