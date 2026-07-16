<?php

namespace App\Filament\Resources\WebsitePopups\Schemas;

use App\Models\WebsitePopup;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class WebsitePopupForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make('Popup Content')
                    ->description('Choose whether this popup is a complete poster, a promotional image with text, or a text-only announcement. The internal name is visible only to administrators.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('internal_name')
                            ->label('Internal Name')
                            ->placeholder('Example: Tax Return Deadline — September')
                            ->helperText('Admin-only label used to identify this popup later.')
                            ->required()
                            ->maxLength(255),
                        Select::make('content_type')
                            ->label('Popup Content Type')
                            ->options(WebsitePopup::contentTypeOptions())
                            ->default('image_text')
                            ->helperText('Choose Image Only when the uploaded poster already contains all wording and design.')
                            ->live()
                            ->required(),
                        TextInput::make('badge_text')
                            ->label('Small Badge / Category')
                            ->placeholder('Important Update')
                            ->helperText('Optional short label shown above the heading.')
                            ->maxLength(80)
                            ->visible(fn ($get): bool => $get('content_type') !== 'image_only'),
                        TextInput::make('title')
                            ->label('Public Heading')
                            ->placeholder('Income Tax Return Filing Is Now Open')
                            ->helperText('Keep the heading concise and easy to understand.')
                            ->required(fn ($get): bool => $get('content_type') !== 'image_only')
                            ->maxLength(255)
                            ->visible(fn ($get): bool => $get('content_type') !== 'image_only')
                            ->columnSpanFull(),
                        Textarea::make('message')
                            ->label('Public Message')
                            ->placeholder('Explain the update, deadline, new service or required action in simple language.')
                            ->helperText('Plain text is used for security. Line breaks will be preserved on the website.')
                            ->rows(6)
                            ->required(fn ($get): bool => $get('content_type') !== 'image_only')
                            ->visible(fn ($get): bool => $get('content_type') !== 'image_only')
                            ->columnSpanFull(),
                        FileUpload::make('image')
                            ->label('Popup Image / Complete Poster')
                            ->disk('public')
                            ->directory('popups')
                            ->visibility('public')
                            ->image()
                            ->imageEditor()
                            ->preventFilePathTampering()
                            ->maxSize(5120)
                            ->required(fn ($get): bool => $get('content_type') === 'image_only')
                            ->visible(fn ($get): bool => $get('content_type') !== 'text_only')
                            ->helperText('JPG, PNG or WebP under 5 MB. For Image Only, upload the complete designed poster; the website preserves its aspect ratio.')
                            ->columnSpanFull(),
                        Select::make('image_fit')
                            ->label('Image Display Method')
                            ->options(WebsitePopup::imageFitOptions())
                            ->default('full')
                            ->helperText('Show Full Image is safest for posters because it never crops text or contact details.')
                            ->visible(fn ($get): bool => $get('content_type') !== 'text_only')
                            ->required(),
                    ]),

                Section::make('Buttons & Client Action')
                    ->description('For an image-only poster, the primary link makes the complete image clickable. Internal paths may be entered as /services or /contact; full secure links may also be used.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('cta_label')
                            ->label('Primary Button Label')
                            ->placeholder('View Service')
                            ->helperText('For Image Only, this label is used for accessibility while the complete poster becomes clickable.')
                            ->maxLength(80),
                        TextInput::make('cta_url')
                            ->label('Primary Button / Poster Link')
                            ->placeholder('/services or https://example.com/page')
                            ->helperText('Allowed: internal /paths, https/http links, mailto and tel links. Unsafe link types are removed automatically.')
                            ->maxLength(2048),
                        Toggle::make('cta_new_tab')
                            ->label('Open Primary Link in New Tab')
                            ->helperText('Recommended only for external websites.')
                            ->default(false),
                        TextInput::make('secondary_label')
                            ->label('Secondary Button Label')
                            ->placeholder('Contact Us')
                            ->maxLength(80)
                            ->visible(fn ($get): bool => $get('content_type') !== 'image_only'),
                        TextInput::make('secondary_url')
                            ->label('Secondary Button Link')
                            ->placeholder('/contact')
                            ->maxLength(2048)
                            ->visible(fn ($get): bool => $get('content_type') !== 'image_only')
                            ->columnSpanFull(),
                    ]),

                Section::make('Presentation, Display Rules & Schedule')
                    ->description('Position and size are applied independently. Image-only posters can use Responsive Image Size so the complete artwork fits inside desktop and mobile screens.')
                    ->columns(2)
                    ->schema([
                        Select::make('theme')
                            ->label('Popup Visual Style')
                            ->options(WebsitePopup::themeOptions())
                            ->default('navy_gold')
                            ->helperText('This styles text-based popup areas. Image-only posters keep their own artwork unchanged.')
                            ->required(),
                        Select::make('position')
                            ->label('Popup Position')
                            ->options(WebsitePopup::positionOptions())
                            ->default('center')
                            ->helperText('Exact Center, both corners, and top/bottom banners now retain their selected position on all screen sizes.')
                            ->required(),
                        Select::make('popup_size')
                            ->label('Popup Size')
                            ->options(WebsitePopup::sizeOptions())
                            ->default('medium')
                            ->helperText('Responsive Image Size is recommended for a complete advertisement poster.')
                            ->required(),
                        Select::make('overlay_style')
                            ->label('Background Overlay')
                            ->options(WebsitePopup::overlayOptions())
                            ->default('none')
                            ->helperText('No Overlay keeps the webpage visible and usable behind the announcement.')
                            ->required(),
                        Select::make('display_scope')
                            ->label('Where to Show')
                            ->options(WebsitePopup::scopeOptions())
                            ->default('home')
                            ->helperText('Homepage only is recommended for most announcements.')
                            ->required(),
                        Select::make('frequency')
                            ->label('How Often Each Visitor Sees It')
                            ->options(WebsitePopup::frequencyOptions())
                            ->default('once_per_session')
                            ->helperText('Once per session is the least intrusive option. Use Every Visit while testing.')
                            ->required(),
                        TextInput::make('delay_seconds')
                            ->label('Open After (Seconds)')
                            ->helperText('Use 0–30 seconds. Two or three seconds usually feels natural.')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(30)
                            ->default(2)
                            ->required(),
                        DateTimePicker::make('starts_at')
                            ->label('Start Showing At')
                            ->helperText('Optional. Leave empty to start immediately after activation.')
                            ->seconds(false)
                            ->timezone(config('app.timezone')),
                        DateTimePicker::make('ends_at')
                            ->label('Stop Showing At')
                            ->helperText('Optional. Leave empty for no automatic expiry.')
                            ->seconds(false)
                            ->timezone(config('app.timezone')),
                        TextInput::make('sort_order')
                            ->label('Priority / Sort Order')
                            ->helperText('Lower number has higher priority when schedules overlap.')
                            ->numeric()
                            ->default(0)
                            ->required(),
                        Toggle::make('is_dismissible')
                            ->label('Allow Visitor to Close Popup')
                            ->helperText('Recommended. If disabled without a button, the system automatically restores the close option.')
                            ->default(true),
                        Toggle::make('is_active')
                            ->label('Active on Website')
                            ->helperText('Keep off while preparing. Turn on when the popup is ready to publish.')
                            ->default(false)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
