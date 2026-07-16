<?php

namespace App\Filament\Resources\WebsitePopups;

use App\Filament\Resources\WebsitePopups\Pages\CreateWebsitePopup;
use App\Filament\Resources\WebsitePopups\Pages\EditWebsitePopup;
use App\Filament\Resources\WebsitePopups\Pages\ListWebsitePopups;
use App\Filament\Resources\WebsitePopups\Schemas\WebsitePopupForm;
use App\Filament\Resources\WebsitePopups\Tables\WebsitePopupsTable;
use App\Models\WebsitePopup;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class WebsitePopupResource extends Resource
{
    protected static ?string $model = WebsitePopup::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-megaphone';

    protected static string|\UnitEnum|null $navigationGroup = 'Marketing';

    protected static ?string $modelLabel = 'Website Popup';

    protected static ?string $pluralModelLabel = 'Website Popups';

    protected static ?int $navigationSort = 45;

    public static function form(Schema $schema): Schema
    {
        return WebsitePopupForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return WebsitePopupsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListWebsitePopups::route('/'),
            'create' => CreateWebsitePopup::route('/create'),
            'edit' => EditWebsitePopup::route('/{record}/edit'),
        ];
    }
}
