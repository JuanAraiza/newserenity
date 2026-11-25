<?php

namespace App\Filament\Resources\Properties\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PropertiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('legacy_id')
                    ->label('Legacy ID')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('location.name')
                    ->label('Ubicación')
                    ->searchable(),
                TextColumn::make('name')
                    ->label('Propiedad')
                    ->searchable(),
                TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable(),
                TextColumn::make('bedrooms')
                    ->label('Habitaciones')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('guests')
                    ->label('Ocupantes')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('price_weekly')
                    ->label('Precio semanal')
                    ->money('USD')
                    ->sortable(),
                IconColumn::make('is_featured')
                    ->label('Destacada')
                    ->boolean(),
                IconColumn::make('is_published')
                    ->label('Publicada')
                    ->boolean(),
                IconColumn::make('is_long_term')
                    ->label('Long term')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->label('Creada')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Actualizada')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('location_id')
                    ->label('Ubicación')
                    ->relationship('location', 'name'),
                TernaryFilter::make('is_published')
                    ->label('Publicada'),
                TernaryFilter::make('is_featured')
                    ->label('Destacada'),
                TernaryFilter::make('is_long_term')
                    ->label('Long term'),
            ])
            ->defaultSort('id', 'desc')
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
