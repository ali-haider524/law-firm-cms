<?php

namespace App\Filament\Resources\TeamMembers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class TeamMemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('name')->required()->maxLength(255),
                TextInput::make('designation')->maxLength(255),
                FileUpload::make('photo')->image()->directory('team')->imageEditor(),
                TextInput::make('email')->email()->maxLength(255),
                TextInput::make('phone')->tel()->maxLength(255),
                TextInput::make('linkedin_url')->url()->maxLength(255),
                Textarea::make('bio')->rows(6)->columnSpanFull(),
                TextInput::make('sort_order')->numeric()->default(0)->required(),
                Toggle::make('is_featured')->label('Featured on Homepage')->default(false),
                Toggle::make('is_active')->default(true)->required(),
            ]);
    }
}
