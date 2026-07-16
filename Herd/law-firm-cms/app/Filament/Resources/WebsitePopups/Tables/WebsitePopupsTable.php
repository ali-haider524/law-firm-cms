<?php

namespace App\Filament\Resources\WebsitePopups\Tables;

use App\Models\WebsitePopup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class WebsitePopupsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('internal_name')
                    ->label('Admin Name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('title')
                    ->label('Public Heading')
                    ->searchable()
                    ->limit(45),
                TextColumn::make('content_type')
                    ->label('Content')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => WebsitePopup::contentTypeOptions()[$state] ?? ucfirst(str_replace('_', ' ', (string) $state))),
                TextColumn::make('popup_size')
                    ->label('Size')
                    ->formatStateUsing(fn (?string $state): string => WebsitePopup::sizeOptions()[$state] ?? ucfirst(str_replace('_', ' ', (string) $state)))
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('theme')
                    ->label('Style')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => WebsitePopup::themeOptions()[$state] ?? ucfirst((string) $state)),
                TextColumn::make('position')
                    ->label('Position')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => WebsitePopup::positionOptions()[$state] ?? ucfirst(str_replace('_', ' ', (string) $state)))
                    ->toggleable(),
                TextColumn::make('overlay_style')
                    ->label('Overlay')
                    ->formatStateUsing(fn (?string $state): string => WebsitePopup::overlayOptions()[$state] ?? ucfirst((string) $state))
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('display_scope')
                    ->label('Shows On')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => WebsitePopup::scopeOptions()[$state] ?? ucfirst((string) $state)),
                TextColumn::make('frequency')
                    ->label('Frequency')
                    ->formatStateUsing(fn (?string $state): string => WebsitePopup::frequencyOptions()[$state] ?? ucfirst((string) $state))
                    ->toggleable(),
                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->sortable(),
                TextColumn::make('starts_at')
                    ->label('Starts')
                    ->dateTime('d M Y, h:i A')
                    ->placeholder('Immediately')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('ends_at')
                    ->label('Ends')
                    ->dateTime('d M Y, h:i A')
                    ->placeholder('No expiry')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('sort_order')
                    ->label('Priority')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([])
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
