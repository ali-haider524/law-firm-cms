<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('client_name')->required()->maxLength(255),
                TextInput::make('client_title')->maxLength(255),
                Textarea::make('content')->required()->rows(5)->columnSpanFull(),
                TextInput::make('rating')->numeric()->minValue(1)->maxValue(5)->default(5)->required(),
                TextInput::make('sort_order')->numeric()->default(0)->required(),
                Toggle::make('is_active')->default(true)->required(),
            ]);
    }
}
