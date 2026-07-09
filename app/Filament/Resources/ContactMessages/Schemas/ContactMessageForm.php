<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ContactMessageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')->disabled()->dehydrated(false),
                TextInput::make('phone')->disabled()->dehydrated(false),
                TextInput::make('email')->disabled()->dehydrated(false),
                TextInput::make('service_interest')->disabled()->dehydrated(false),
                TextInput::make('subject')->disabled()->dehydrated(false),
                TextInput::make('source')->disabled()->dehydrated(false),
                Textarea::make('message')->disabled()->dehydrated(false)->rows(6)->columnSpanFull(),
                Select::make('status')
                    ->options([
                        'new' => 'New',
                        'contacted' => 'Contacted',
                        'closed' => 'Closed',
                    ])
                    ->required(),
                DateTimePicker::make('read_at')->seconds(false),
                Textarea::make('internal_notes')
                    ->label('Internal Notes')
                    ->helperText('Private notes for admin team only. Never shown publicly.')
                    ->rows(5)
                    ->columnSpanFull(),
                TextInput::make('ip_address')->disabled()->dehydrated(false),
                Textarea::make('user_agent')->disabled()->dehydrated(false)->rows(2)->columnSpanFull(),
                Textarea::make('referrer')->disabled()->dehydrated(false)->rows(2)->columnSpanFull(),
            ]);
    }
}
