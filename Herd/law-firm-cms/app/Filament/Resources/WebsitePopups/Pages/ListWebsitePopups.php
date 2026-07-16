<?php

namespace App\Filament\Resources\WebsitePopups\Pages;

use App\Filament\Resources\WebsitePopups\WebsitePopupResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListWebsitePopups extends ListRecords
{
    protected static string $resource = WebsitePopupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Create Website Popup'),
        ];
    }
}
