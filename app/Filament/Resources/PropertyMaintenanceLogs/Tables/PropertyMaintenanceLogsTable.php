<?php

namespace App\Filament\Resources\PropertyMaintenanceLogs\Tables;

use App\Models\PropertyMaintenanceLog;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PropertyMaintenanceLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('maintenance_date')
                    ->label('Fecha')
                    ->date()
                    ->sortable(),
                TextColumn::make('property.name')
                    ->label('Propiedad')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('repair_title')
                    ->label('Reparación')
                    ->searchable()
                    ->limit(45),
                TextColumn::make('maintenanceStaff.name')
                    ->label('Responsable')
                    ->searchable(),
                TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => PropertyMaintenanceLog::statusOptions()[$state] ?? $state),
                TextColumn::make('cost')
                    ->label('Costo')
                    ->money('USD')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Estado')
                    ->options(PropertyMaintenanceLog::statusOptions()),
                SelectFilter::make('property_id')
                    ->label('Propiedad')
                    ->relationship('property', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('maintenance_date', 'desc');
    }
}
