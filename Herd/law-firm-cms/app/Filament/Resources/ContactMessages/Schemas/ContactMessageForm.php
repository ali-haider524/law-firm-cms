<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContactMessageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make('Client Inquiry')
                    ->description('This information came from the public contact form. It is read-only to protect the original inquiry record.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')->label('Client Name')->disabled()->dehydrated(false),
                        TextInput::make('phone')->label('Phone / WhatsApp')->disabled()->dehydrated(false),
                        TextInput::make('email')->disabled()->dehydrated(false),
                        TextInput::make('service_interest')->label('Service Interest')->disabled()->dehydrated(false),
                        TextInput::make('subject')->disabled()->dehydrated(false)->columnSpanFull(),
                        Textarea::make('message')->disabled()->dehydrated(false)->rows(6)->columnSpanFull(),
                    ]),

                Section::make('Admin Follow-up Workflow')
                    ->description('Only admins can update these private workflow fields. They are never shown on the public website.')
                    ->columns(2)
                    ->schema([
                        Select::make('status')
                            ->helperText('Use this to track lead progress from new inquiry to closed matter.')
                            ->options([
                                'new' => 'New',
                                'contacted' => 'Contacted',
                                'in_progress' => 'In Progress',
                                'converted' => 'Converted',
                                'closed' => 'Closed',
                            ])
                            ->required(),
                        Select::make('priority')
                            ->helperText('Use High/Urgent for time-sensitive company, tax, SECP or PSEB matters.')
                            ->options([
                                'normal' => 'Normal',
                                'high' => 'High',
                                'urgent' => 'Urgent',
                            ])
                            ->default('normal')
                            ->required(),
                        DateTimePicker::make('read_at')
                            ->helperText('Automatically set when opened; can be adjusted if needed.')
                            ->seconds(false),
                        DateTimePicker::make('last_contacted_at')
                            ->helperText('Set when the client is contacted by phone, WhatsApp or email.')
                            ->seconds(false),
                        Textarea::make('internal_notes')
                            ->label('Internal Notes')
                            ->helperText('Private notes for authorized admins only. Never shown publicly.')
                            ->rows(5)
                            ->columnSpanFull(),
                    ]),

                Section::make('Security & Source Data')
                    ->description('Technical source details help detect spam and are stored privately.')
                    ->columns(2)
                    ->collapsed()
                    ->schema([
                        TextInput::make('source')->disabled()->dehydrated(false),
                        TextInput::make('ip_address')->disabled()->dehydrated(false),
                        Textarea::make('user_agent')->disabled()->dehydrated(false)->rows(2)->columnSpanFull(),
                        Textarea::make('referrer')->disabled()->dehydrated(false)->rows(2)->columnSpanFull(),
                    ]),
            ]);
    }
}
