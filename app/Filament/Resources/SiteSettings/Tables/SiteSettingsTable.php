<?php

namespace App\Filament\Resources\SiteSettings\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SiteSettingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('group')->badge()->searchable()->sortable(),
                TextColumn::make('label')->searchable()->sortable()->description(fn ($record) => $record->key),
                TextColumn::make('value')->limit(45)->wrap()->toggleable(),
                TextColumn::make('type')->badge()->sortable(),
                IconColumn::make('is_public')->boolean()->label('Public'),
                TextColumn::make('sort_order')->numeric()->sortable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('group')
                    ->options([
                        'general' => 'General / Brand',
                        'appearance' => 'Appearance / Theme',
                        'contact' => 'Contact',
                        'homepage' => 'Homepage',
                        'services' => 'Services Page',
                        'cta' => 'Call to Action',
                        'footer' => 'Footer',
                        'seo' => 'SEO',
                        'legal' => 'Legal',
                    ]),
                SelectFilter::make('type')
                    ->options([
                        'text' => 'Short Text',
                        'textarea' => 'Long Text',
                        'email' => 'Email',
                        'phone' => 'Phone',
                        'url' => 'URL',
                        'image' => 'Image Upload',
                        'theme' => 'Theme Preset',
                        'color' => 'Advanced Color / Hex',
                        'font' => 'Font Choice',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
