<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('service_category_id')
                    ->label('Service Category')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload(),
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                TextInput::make('slug')
                    ->helperText('Leave empty and the system will generate it from the title.')
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                TextInput::make('icon')
                    ->helperText('Optional icon keyword, e.g. shield, document, scale.')
                    ->maxLength(255),
                Textarea::make('short_description')
                    ->label('Short Description')
                    ->maxLength(500)
                    ->rows(3)
                    ->columnSpanFull(),
                RichEditor::make('content')
                    ->label('Main Service Detail')
                    ->helperText('Full service description shown on the public detail page.')
                    ->columnSpanFull(),
                RichEditor::make('requirements')
                    ->label('Required Documents / Information')
                    ->helperText('Add document checklist, eligibility, and client requirements.')
                    ->columnSpanFull(),
                RichEditor::make('process_steps')
                    ->label('Process / Timeline')
                    ->helperText('Explain the step-by-step process and expected timeline.')
                    ->columnSpanFull(),
                RichEditor::make('faqs')
                    ->label('FAQs')
                    ->helperText('Optional service-specific FAQs.')
                    ->columnSpanFull(),
                Textarea::make('confidentiality_note')
                    ->label('Confidentiality Note')
                    ->rows(3)
                    ->columnSpanFull(),
                FileUpload::make('featured_image')
                    ->image()
                    ->directory('services')
                    ->imageEditor(),
                TextInput::make('meta_title')
                    ->maxLength(255),
                Textarea::make('meta_description')
                    ->rows(3)
                    ->columnSpanFull(),
                TextInput::make('sort_order')
                    ->numeric()
                    ->default(0)
                    ->required(),
                Toggle::make('is_featured')
                    ->label('Show on Homepage')
                    ->default(false),
                Select::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                    ])
                    ->default('draft')
                    ->required(),
                DateTimePicker::make('published_at')
                    ->seconds(false),
            ]);
    }
}
