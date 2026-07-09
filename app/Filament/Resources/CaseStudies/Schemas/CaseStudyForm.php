<?php

namespace App\Filament\Resources\CaseStudies\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CaseStudyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('service_id')
                    ->label('Related Service')
                    ->relationship('service', 'title')
                    ->searchable()
                    ->preload(),
                TextInput::make('title')->required()->maxLength(255),
                TextInput::make('slug')
                    ->helperText('Leave empty and the system will generate it from title.')
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                TextInput::make('client_name')->maxLength(255),
                Toggle::make('is_anonymous')
                    ->label('Keep client anonymous on public website')
                    ->default(true),
                TextInput::make('outcome')->maxLength(255),
                Textarea::make('summary')->maxLength(700)->rows(3)->columnSpanFull(),
                RichEditor::make('content')->columnSpanFull(),
                FileUpload::make('featured_image')->image()->directory('case-studies')->imageEditor(),
                TextInput::make('meta_title')->maxLength(255),
                Textarea::make('meta_description')->rows(3)->columnSpanFull(),
                TextInput::make('sort_order')->numeric()->default(0)->required(),
                Toggle::make('is_featured')->label('Show on Homepage')->default(false),
                Select::make('status')
                    ->options(['draft' => 'Draft', 'published' => 'Published'])
                    ->default('draft')
                    ->required(),
                DateTimePicker::make('published_at')->seconds(false),
            ]);
    }
}
