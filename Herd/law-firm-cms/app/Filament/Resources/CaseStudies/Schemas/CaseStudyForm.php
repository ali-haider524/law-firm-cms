<?php

namespace App\Filament\Resources\CaseStudies\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CaseStudyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make('Case Study Identity')
                    ->description('Publish success highlights carefully. Use anonymous mode where client confidentiality matters.')
                    ->columns(2)
                    ->schema([
                        Select::make('service_id')
                            ->label('Related Service')
                            ->relationship('service', 'title')
                            ->searchable()
                            ->preload(),
                        TextInput::make('title')->required()->maxLength(255),
                        TextInput::make('slug')
                            ->helperText('Optional. Leave empty and the system will generate it from title.')
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        TextInput::make('client_name')
                            ->helperText('Only shown publicly if anonymous mode is off.')
                            ->maxLength(255),
                        Toggle::make('is_anonymous')
                            ->label('Keep client anonymous on public website')
                            ->helperText('Recommended for confidential legal/tax matters.')
                            ->default(true),
                        TextInput::make('outcome')->maxLength(255),
                        Textarea::make('summary')->maxLength(700)->rows(3)->columnSpanFull(),
                        RichEditor::make('content')->columnSpanFull(),
                        FileUpload::make('featured_image')
                            ->disk('public')
                            ->directory('case-studies')
                            ->visibility('public')
                            ->image()
                            ->imageEditor()
                            ->maxSize(4096)
                            ->helperText('Optional public case-study image. Recommended: wide JPG/PNG/WebP under 4 MB.')
                            ->columnSpanFull(),
                    ]),

                Section::make('Publishing & SEO')
                    ->columns(2)
                    ->schema([
                        TextInput::make('meta_title')->maxLength(255),
                        Textarea::make('meta_description')->rows(3)->columnSpanFull(),
                        TextInput::make('sort_order')->numeric()->default(0)->required(),
                        Toggle::make('is_featured')->label('Show on Homepage')->default(false),
                        Select::make('status')
                            ->options(['draft' => 'Draft / Hidden', 'published' => 'Published / Public'])
                            ->default('draft')
                            ->required(),
                        DateTimePicker::make('published_at')
                            ->helperText('Optional. Leave empty and it is set automatically when published.')
                            ->seconds(false),
                    ]),
            ]);
    }
}
