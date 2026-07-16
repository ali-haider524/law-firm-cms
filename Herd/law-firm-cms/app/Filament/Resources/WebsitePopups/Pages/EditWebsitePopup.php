<?php

namespace App\Filament\Resources\WebsitePopups\Pages;

use App\Filament\Resources\WebsitePopups\WebsitePopupResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditWebsitePopup extends EditRecord
{
    protected static string $resource = WebsitePopupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
