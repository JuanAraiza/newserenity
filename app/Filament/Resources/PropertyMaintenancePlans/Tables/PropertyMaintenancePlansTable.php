<?php

namespace App\Filament\Resources\PropertyMaintenancePlans\Tables;

use App\Models\PropertyMaintenancePlan;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class PropertyMaintenancePlansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('property.name')
                    ->label('Propiedad')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('title')
                    ->label('Plan')
                    ->searchable(),
                TextColumn::make('maintenance_type')
                    ->label('Tipo')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => PropertyMaintenancePlan::typeOptions()[$state] ?? $state),
                TextColumn::make('assignedStaff.name')
                    ->label('Responsable')
                    ->searchable(),
                TextColumn::make('frequency_days')
                    ->label('Frecuencia (días)')
                    ->numeric(),
                TextColumn::make('next_due_date')
                    ->label('Próximo')
                    ->date()
                    ->sortable(),
                IconColumn::make('is_active')
                    ->label('Activo')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('maintenance_type')
                    ->label('Tipo')
                    ->options(PropertyMaintenancePlan::typeOptions()),
                SelectFilter::make('property_id')
                    ->label('Propiedad')
                    ->relationship('property', 'name')
                    ->searchable()
                    ->preload(),
                TernaryFilter::make('is_active')
                    ->label('Activo'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('next_due_date');
    }
}
