<?php

namespace App\Filament\Resources\SiteSettings\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SiteSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make('Setting Identity')
                    ->description('Use settings to control website name, logo, favicon, contact details, colors, homepage copy, CTA text and footer content.')
                    ->columns(2)
                    ->schema([
                        Select::make('group')
                            ->required()
                            ->searchable()
                            ->options([
                                'general' => 'General / Brand',
                                'appearance' => 'Appearance',
                                'contact' => 'Contact',
                                'homepage' => 'Homepage',
                                'cta' => 'Call to Action',
                                'footer' => 'Footer',
                                'seo' => 'SEO',
                                'legal' => 'Legal',
                            ])
                            ->default('general'),
                        TextInput::make('key')
                            ->required()
                            ->helperText('Examples: firm_name, logo, favicon, primary_color, hero_title')
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        TextInput::make('label')
                            ->required()
                            ->maxLength(255),
                        Select::make('type')
                            ->options([
                                'text' => 'Short Text',
                                'textarea' => 'Long Text',
                                'email' => 'Email',
                                'phone' => 'Phone',
                                'url' => 'URL',
                                'image' => 'Image Upload',
                                'color' => 'Color / Hex',
                                'font' => 'Font Choice',
                            ])
                            ->live()
                            ->default('text')
                            ->required(),
                    ]),

                Section::make('Value')
                    ->columns(1)
                    ->schema([
                        FileUpload::make('value')
                            ->label('Image File')
                            ->disk('public')
                            ->directory('site')
                            ->image()
                            ->imageEditor()
                            ->visibility('public')
                            ->helperText('Use this for logo and favicon. Recommended logo: transparent PNG/SVG style, favicon: square PNG/ICO.')
                            ->visible(fn ($get): bool => $get('type') === 'image'),
                        Select::make('value')
                            ->label('Font Choice')
                            ->options([
                                'Inter' => 'Inter / Modern Sans',
                                'System' => 'System UI',
                                'Serif' => 'Serif / Traditional Legal',
                            ])
                            ->visible(fn ($get): bool => $get('type') === 'font'),
                        TextInput::make('value')
                            ->label('Color Value')
                            ->placeholder('#07182f')
                            ->helperText('Use valid hex color, e.g. #07182f or #b9852b.')
                            ->visible(fn ($get): bool => $get('type') === 'color'),
                        Textarea::make('value')
                            ->label('Text Value')
                            ->rows(5)
                            ->helperText('This value appears on the public website when the setting is used by a section.')
                            ->hidden(fn ($get): bool => in_array($get('type'), ['image', 'font', 'color'], true)),
                    ]),

                Section::make('Visibility & Ordering')
                    ->columns(2)
                    ->schema([
                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0)
                            ->required(),
                        Toggle::make('is_public')
                            ->label('Available to public website')
                            ->default(true)
                            ->required(),
                    ]),
            ]);
    }
}
