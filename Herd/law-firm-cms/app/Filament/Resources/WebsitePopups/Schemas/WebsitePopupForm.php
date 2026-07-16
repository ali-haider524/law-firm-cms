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
                    ->description('Create a clear legal update, deadline reminder, new service announcement or important client notice. The internal name is visible only to administrators.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('internal_name')
                            ->label('Internal Name')
                            ->placeholder('Example: Tax Return Deadline — September')
                            ->helperText('Admin-only label used to identify this popup later.')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('badge_text')
                            ->label('Small Badge / Category')
                            ->placeholder('Important Update')
                            ->helperText('Optional short label shown above the heading.')
                            ->maxLength(80),
                        TextInput::make('title')
                            ->label('Public Heading')
                            ->placeholder('Income Tax Return Filing Is Now Open')
                            ->helperText('Keep the heading concise and easy to understand.')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Textarea::make('message')
                            ->label('Public Message')
                            ->placeholder('Explain the update, deadline, new service or required action in simple language.')
                            ->helperText('Plain text is used for security. Line breaks will be preserved on the website.')
                            ->rows(6)
                            ->required()
                            ->columnSpanFull(),
                        FileUpload::make('image')
                            ->label('Optional Popup Image')
                            ->disk('public')
                            ->directory('popups')
                            ->visibility('public')
                            ->image()
                            ->imageEditor()
                            ->preventFilePathTampering()
                            ->maxSize(3072)
                            ->helperText('Optional JPG, PNG or WebP image under 3 MB. A wide image works best.')
                            ->columnSpanFull(),
                    ]),

                Section::make('Buttons & Client Action')
                    ->description('Add an optional action such as View Service, Contact Us or WhatsApp. Internal paths may be entered as /services or /contact; full secure links may also be used.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('cta_label')
                            ->label('Primary Button Label')
                            ->placeholder('View Service')
                            ->maxLength(80),
                        TextInput::make('cta_url')
                            ->label('Primary Button Link')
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
                            ->maxLength(80),
                        TextInput::make('secondary_url')
                            ->label('Secondary Button Link')
                            ->placeholder('/contact')
                            ->maxLength(2048)
                            ->columnSpanFull(),
                    ]),

                Section::make('Display Rules & Schedule')
                    ->description('Control where, when and how often the popup appears. If several popups overlap, the lowest sort-order number is shown first.')
                    ->columns(2)
                    ->schema([
                        Select::make('theme')
                            ->label('Popup Visual Style')
                            ->options(WebsitePopup::themeOptions())
                            ->default('navy_gold')
                            ->helperText('Choose a style that matches the importance of the update.')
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
                            ->helperText('Once per session is the least intrusive option.')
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
                            ->seconds(false),
                        DateTimePicker::make('ends_at')
                            ->label('Stop Showing At')
                            ->helperText('Optional. Leave empty for no automatic expiry.')
                            ->seconds(false),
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
