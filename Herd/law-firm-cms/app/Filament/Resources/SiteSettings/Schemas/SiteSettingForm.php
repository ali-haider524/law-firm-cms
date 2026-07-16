<?php

namespace App\Filament\Resources\SiteSettings\Schemas;

use App\Models\SiteSetting;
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
                Section::make('What this setting controls')
                    ->description('Use these settings to control the public website without editing code. The key is the system name; the label is what admins see.')
                    ->columns(2)
                    ->schema([
                        Select::make('group')
                            ->required()
                            ->searchable()
                            ->helperText('This only organizes settings in the admin panel.')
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
                            ->helperText('System key. Examples: firm_name, logo, favicon, whatsapp, theme_preset, hero_title. Spaces are automatically converted to underscores.')
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        TextInput::make('label')
                            ->required()
                            ->helperText('Friendly admin label, for example: Firm Name, WhatsApp Number, Homepage Title.')
                            ->maxLength(255),
                        Select::make('type')
                            ->options([
                                'text' => 'Short Text',
                                'textarea' => 'Long Text',
                                'email' => 'Email',
                                'phone' => 'Phone / WhatsApp',
                                'url' => 'URL',
                                'image' => 'Image Upload',
                                'theme' => 'Theme Preset',
                                'color' => 'Advanced Color / Hex',
                                'font' => 'Font Choice',
                            ])
                            ->helperText('Choose the right input type so the admin user gets the correct field.')
                            ->live()
                            ->default('text')
                            ->required(),
                    ]),

                Section::make('Setting Value')
                    ->description('The value below is what the public website uses. Helpful examples are shown automatically.')
                    ->columns(1)
                    ->schema([
                        FileUpload::make('value')
                            ->label('Image File')
                            ->disk('public')
                            ->directory('site')
                            ->visibility('public')
                            ->image()
                            ->imageEditor()
                            ->maxSize(2048)
                            ->helperText('Use for logo and favicon. The public website will show this automatically. Recommended logo: transparent PNG/WebP. Favicon: square PNG/ICO under 2 MB.')
                            ->visible(fn ($get): bool => $get('type') === 'image')
                            ->dehydrated(fn ($get): bool => $get('type') === 'image'),
                        Select::make('value')
                            ->label('Website Theme')
                            ->options(SiteSetting::themeOptions())
                            ->helperText('Recommended for normal users. One selection updates header, buttons, cards, CTA, footer and accents across the whole website after saving.')
                            ->visible(fn ($get): bool => $get('type') === 'theme')
                            ->dehydrated(fn ($get): bool => $get('type') === 'theme'),
                        Select::make('value')
                            ->label('Font Choice')
                            ->options([
                                'Professional Sans' => 'Professional Sans — clean and balanced (recommended)',
                                'Inter' => 'Modern Sans — compact and contemporary',
                                'System' => 'System UI — familiar on every device',
                                'Classic Legal' => 'Classic Legal — serif headings with readable sans body',
                                'Serif' => 'Traditional Serif — serif headings and body text',
                            ])
                            ->helperText('This choice applies to the public website after saving. Professional Sans gives the cleanest corporate result; Classic Legal changes headings only.')
                            ->visible(fn ($get): bool => $get('type') === 'font')
                            ->dehydrated(fn ($get): bool => $get('type') === 'font'),
                        TextInput::make('value')
                            ->label('Value')
                            ->placeholder(fn ($get): string => match ($get('key')) {
                                'firm_name' => 'Quick Legal Corporation',
                                'email' => 'info@example.com',
                                'phone' => '+92 300 0000000',
                                'whatsapp' => '0300 0000000 or +92 300 0000000',
                                'address' => 'Lahore, Pakistan',
                                default => 'Enter value here',
                            })
                            ->helperText(fn ($get): string => match ($get('key')) {
                                'whatsapp' => 'Enter Pakistani mobile number in any common style. The system automatically converts it into a working WhatsApp link.',
                                'phone' => 'Shown publicly in the header/footer. Use a readable format such as +92 300 0000000.',
                                'email' => 'Shown publicly and used for mailto links. SMTP email sending is configured separately in .env.',
                                'logo', 'favicon' => 'Change type to Image Upload for this setting.',
                                default => 'Short public text value used by the selected website section.',
                            })
                            ->maxLength(2000)
                            ->visible(fn ($get): bool => in_array($get('type'), ['text', 'email', 'phone', 'url'], true))
                            ->dehydrated(fn ($get): bool => in_array($get('type'), ['text', 'email', 'phone', 'url'], true)),
                        TextInput::make('value')
                            ->label('Color Value')
                            ->placeholder('#07182f')
                            ->helperText('Advanced only. Normal admins should use Theme Preset. Hex colors apply only when theme_preset is set to Custom Colors.')
                            ->visible(fn ($get): bool => $get('type') === 'color')
                            ->dehydrated(fn ($get): bool => $get('type') === 'color'),
                        Textarea::make('value')
                            ->label('Long Text Value')
                            ->rows(6)
                            ->helperText('Use for homepage paragraphs, footer description, legal text, CTA text and longer section content.')
                            ->visible(fn ($get): bool => $get('type') === 'textarea')
                            ->dehydrated(fn ($get): bool => $get('type') === 'textarea'),
                    ]),

                Section::make('Visibility & Ordering')
                    ->description('Public settings are shared with the website. Private settings stay inside admin only.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0)
                            ->helperText('Lower number appears first in the settings list.')
                            ->required(),
                        Toggle::make('is_public')
                            ->label('Available to public website')
                            ->default(true)
                            ->helperText('Turn off only for internal/private admin notes.')
                            ->required(),
                    ]),
            ]);
    }
}
