<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make('Insight / Blog Post')
                    ->description('Create client-friendly legal, tax and compliance updates. Published posts appear on the public Insights page and sitemap.')
                    ->columns(2)
                    ->schema([
                        Select::make('post_category_id')
                            ->label('Category')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload(),
                        TextInput::make('title')->required()->maxLength(255),
                        TextInput::make('slug')
                            ->helperText('Optional. Leave empty to generate a clean URL from title.')
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        Textarea::make('excerpt')
                            ->helperText('Short summary shown on cards and search results.')
                            ->maxLength(500)
                            ->rows(3)
                            ->columnSpanFull(),
                        RichEditor::make('content')
                            ->helperText('Main post content shown publicly.')
                            ->columnSpanFull(),
                        FileUpload::make('featured_image')
                            ->disk('public')
                            ->directory('posts')
                            ->visibility('public')
                            ->image()
                            ->imageEditor()
                            ->maxSize(4096)
                            ->helperText('Optional public image. Recommended: wide JPG/PNG/WebP under 4 MB.')
                            ->columnSpanFull(),
                    ]),

                Section::make('Publishing & SEO')
                    ->columns(2)
                    ->schema([
                        TextInput::make('meta_title')->maxLength(255),
                        Textarea::make('meta_description')->rows(3)->columnSpanFull(),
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
