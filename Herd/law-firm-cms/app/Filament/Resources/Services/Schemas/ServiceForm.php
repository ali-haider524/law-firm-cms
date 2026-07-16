<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make('Service Identity')
                    ->description('This controls the service card, public service detail URL, menu/category grouping and SEO basics.')
                    ->columns(2)
                    ->schema([
                        Select::make('service_category_id')
                            ->label('Service Category')
                            ->relationship('category', 'name')
                            ->helperText('Choose the practice area where this service should appear.')
                            ->searchable()
                            ->preload(),
                        TextInput::make('title')
                            ->helperText('Example: NTN Registration, PSEB Registration, Trademark Registration.')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('slug')
                            ->helperText('Optional. Leave empty and the system will generate a clean URL from the title.')
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        TextInput::make('icon')
                            ->helperText('Optional keyword for future icon use, e.g. shield, document, scale.')
                            ->maxLength(255),
                        Textarea::make('short_description')
                            ->label('Short Description')
                            ->helperText('Appears on cards and search results. Keep it 1–2 clear lines.')
                            ->maxLength(500)
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                Section::make('Public Detail Page Content')
                    ->description('Everything below appears on the complete service detail page.')
                    ->columns(2)
                    ->schema([
                        RichEditor::make('content')
                            ->label('Main Service Detail')
                            ->helperText('Explain what this service is, who needs it, and how Quick Legal Corporation helps.')
                            ->columnSpanFull(),
                        RichEditor::make('requirements')
                            ->label('Required Documents / Information')
                            ->helperText('Add document checklist, eligibility and client requirements.')
                            ->columnSpanFull(),
                        RichEditor::make('process_steps')
                            ->label('Process / Timeline')
                            ->helperText('Explain step-by-step process and expected timeline.')
                            ->columnSpanFull(),
                        RichEditor::make('faqs')
                            ->label('FAQs')
                            ->helperText('Optional service-specific questions and answers.')
                            ->columnSpanFull(),
                        Textarea::make('confidentiality_note')
                            ->label('Confidentiality Note')
                            ->helperText('Short note shown in the consultation box.')
                            ->rows(3)
                            ->columnSpanFull(),
                        FileUpload::make('featured_image')
                            ->label('Service Detail Image')
                            ->disk('public')
                            ->directory('services')
                            ->visibility('public')
                            ->image()
                            ->imageEditor()
                            ->maxSize(4096)
                            ->helperText('Optional image for the service detail page. Recommended: wide JPG/PNG/WebP under 4 MB.')
                            ->columnSpanFull(),
                    ]),

                Section::make('Publishing & SEO')
                    ->description('Draft services stay hidden. Published services appear in search, service pages, sitemap and navigation.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('meta_title')
                            ->helperText('Optional SEO title. If empty, the service title is used.')
                            ->maxLength(255),
                        Textarea::make('meta_description')
                            ->helperText('Short Google/social description, ideally 140–160 characters.')
                            ->rows(3)
                            ->columnSpanFull(),
                        TextInput::make('sort_order')
                            ->helperText('Lower number appears first.')
                            ->numeric()
                            ->default(0)
                            ->required(),
                        Toggle::make('is_featured')
                            ->label('Show on Homepage / Priority Services')
                            ->default(false),
                        Select::make('status')
                            ->helperText('Use Draft until the service content is complete.')
                            ->options([
                                'draft' => 'Draft / Hidden',
                                'published' => 'Published / Public',
                            ])
                            ->default('draft')
                            ->required(),
                        DateTimePicker::make('published_at')
                            ->helperText('Optional. Leave empty and it is set automatically when published.')
                            ->seconds(false),
                    ]),
            ]);
    }
}
