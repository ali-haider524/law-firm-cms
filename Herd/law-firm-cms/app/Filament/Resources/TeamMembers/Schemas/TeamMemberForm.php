<?php

namespace App\Filament\Resources\TeamMembers\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TeamMemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make('Profile Details')
                    ->description('Add the public team profile shown on the homepage and about page. Only active members appear on the website.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->helperText('Full display name shown on the website.')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('designation')
                            ->placeholder('Corporate, Tax & Legal Consultant')
                            ->helperText('Short role title shown under the name.')
                            ->maxLength(255),
                        FileUpload::make('photo')
                            ->label('Public Profile Photo')
                            ->disk('public')
                            ->directory('team')
                            ->visibility('public')
                            ->image()
                            ->imageEditor()
                            ->maxSize(3072)
                            ->helperText('Visible on the website automatically after saving. Recommended: square or portrait JPG/PNG/WebP, under 3 MB.')
                            ->columnSpanFull(),
                        Textarea::make('bio')
                            ->helperText('Short professional profile. Keep it clear and client-friendly.')
                            ->rows(5)
                            ->columnSpanFull(),
                    ]),

                Section::make('Contact & Visibility')
                    ->description('Optional contact fields are private/admin controlled. Turn Active off to hide the member from the public website.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('email')->email()->maxLength(255),
                        TextInput::make('phone')->tel()->maxLength(255),
                        TextInput::make('linkedin_url')->label('LinkedIn URL')->url()->maxLength(255),
                        TextInput::make('sort_order')
                            ->helperText('Lower number appears first.')
                            ->numeric()
                            ->default(0)
                            ->required(),
                        Toggle::make('is_featured')
                            ->label('Featured on Homepage')
                            ->helperText('Use this for key team profiles.')
                            ->default(false),
                        Toggle::make('is_active')
                            ->label('Active on Website')
                            ->helperText('Disable to keep this profile saved but hidden from public pages.')
                            ->default(true)
                            ->required(),
                    ]),
            ]);
    }
}
