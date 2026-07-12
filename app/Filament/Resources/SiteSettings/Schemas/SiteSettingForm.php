<?php

namespace App\Filament\Resources\SiteSettings\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use App\Models\SiteSetting;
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
                    ->description('Control website identity, logo, favicon, theme preset, homepage copy, CTA text, footer, legal pages and SEO. Normal admins can select a theme instead of entering color codes.')
                    ->columns(2)
                    ->schema([
                        Select::make('group')
                            ->required()
                            ->searchable()
                            ->options([
                                'general' => 'General / Brand',
                                'appearance' => 'Appearance / Theme',
                                'contact' => 'Contact',
                                'homepage' => 'Homepage',
                                'services' => 'Services Page',
                                'cta' => 'Call to Action',
                                'footer' => 'Footer',
                                'seo' => 'SEO',
                                'legal' => 'Legal',
                            ])
                            ->default('general'),
                        TextInput::make('key')
                            ->required()
                            ->helperText('Examples: firm_name, logo, favicon, theme_preset, hero_title. Use theme_preset for a whole-site color theme.')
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
                                'theme' => 'Theme Preset',
                                'color' => 'Advanced Color / Hex',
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
                            ->label('Website Theme')
                            ->options(SiteSetting::themeOptions())
                            ->helperText('Recommended: choose one ready-made theme. It updates header, buttons, links, cards, CTA and footer across the whole website.')
                            ->visible(fn ($get): bool => $get('type') === 'theme'),
                        Select::make('value')
                            ->label('Font Choice')
                            ->options([
                                'Professional Sans' => 'Professional Sans / Clean Corporate',
                                'Inter' => 'Inter / Modern Sans',
                                'System' => 'System UI',
                                'Classic Legal' => 'Classic Legal Serif',
                                'Serif' => 'Serif / Traditional Legal',
                            ])
                            ->visible(fn ($get): bool => $get('type') === 'font'),
                        TextInput::make('value')
                            ->label('Color Value')
                            ->placeholder('#07182f')
                            ->helperText('Advanced only. Normal admins should use the Theme Preset setting instead of color codes. These colors apply only when theme_preset is set to Custom Colors.')
                            ->visible(fn ($get): bool => $get('type') === 'color'),
                        Textarea::make('value')
                            ->label('Text Value')
                            ->rows(5)
                            ->helperText('This value appears on the public website when the setting is used by a section.')
                            ->hidden(fn ($get): bool => in_array($get('type'), ['image', 'theme', 'font', 'color'], true)),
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
