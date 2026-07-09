<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Schema;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Select::make('post_category_id')->label('Category')->relationship('category', 'name')->searchable()->preload(),
                TextInput::make('title')->required()->maxLength(255),
                TextInput::make('slug')->helperText('Leave empty to generate from title.')->maxLength(255)->unique(ignoreRecord: true),
                Textarea::make('excerpt')->maxLength(500)->rows(3)->columnSpanFull(),
                RichEditor::make('content')->columnSpanFull(),
                FileUpload::make('featured_image')->image()->directory('posts')->imageEditor(),
                TextInput::make('meta_title')->maxLength(255),
                Textarea::make('meta_description')->rows(3)->columnSpanFull(),
                Select::make('status')->options(['draft'=>'Draft','published'=>'Published'])->default('draft')->required(),
                DateTimePicker::make('published_at')->seconds(false),
            ]);
    }
}
