<?php

namespace App\Filament\Resources\Properties\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RatesRelationManager extends RelationManager
{
    protected static string $relationship = 'rates';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('rate_season_id')
                    ->label('Temporada')
                    ->relationship('season', 'name')
                    ->searchable()
                    ->preload(),
                TextInput::make('season_name')
                    ->label('Temporada (texto libre)')
                    ->maxLength(255),
                TextInput::make('daily_rate')
                    ->label('Tarifa diaria')
                    ->numeric()
                    ->prefix('$'),
                TextInput::make('weekly_rate')
                    ->label('Tarifa semanal')
                    ->numeric()
                    ->prefix('$'),
                TextInput::make('monthly_rate')
                    ->label('Tarifa mensual')
                    ->numeric()
                    ->prefix('$'),
                TextInput::make('minimum_nights')
                    ->label('Noches mínimas')
                    ->numeric(),
                TextInput::make('sort_order')
                    ->label('Orden')
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->label('Activa')
                    ->default(true)
                    ->required()
                    ->inline(false),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('season_name')
            ->columns([
                TextColumn::make('season.name')
                    ->label('Temporada')
                    ->searchable(),
                TextColumn::make('season_name')
                    ->label('Temporada libre')
                    ->searchable(),
                TextColumn::make('daily_rate')
                    ->label('Diaria')
                    ->money('USD')
                    ->sortable(),
                TextColumn::make('weekly_rate')
                    ->label('Semanal')
                    ->money('USD')
                    ->sortable(),
                TextColumn::make('minimum_nights')
                    ->label('Noches mín.')
                    ->sortable(),
                TextColumn::make('sort_order')
                    ->label('Orden')
                    ->sortable(),
                IconColumn::make('is_active')
                    ->label('Activa')
                    ->boolean(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('sort_order');
    }
}
