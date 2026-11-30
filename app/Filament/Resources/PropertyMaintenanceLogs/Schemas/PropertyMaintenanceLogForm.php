<?php

namespace App\Filament\Resources\PropertyMaintenanceLogs\Schemas;

use App\Models\PropertyMaintenanceLog;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PropertyMaintenanceLogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Registro')
                    ->columns(2)
                    ->components([
                        Select::make('property_id')
                            ->label('Propiedad')
                            ->relationship('property', 'name')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Select::make('property_maintenance_plan_id')
                            ->label('Plan de mantenimiento')
                            ->relationship('propertyMaintenancePlan', 'title')
                            ->searchable()
                            ->preload(),
                        Select::make('maintenance_staff_id')
                            ->label('Personal responsable')
                            ->relationship('maintenanceStaff', 'name')
                            ->searchable()
                            ->preload(),
                        DatePicker::make('maintenance_date')
                            ->label('Fecha de mantenimiento')
                            ->default(now())
                            ->required(),
                        Select::make('status')
                            ->label('Estado')
                            ->options(PropertyMaintenanceLog::statusOptions())
                            ->default(PropertyMaintenanceLog::STATUS_COMPLETED)
                            ->required(),
                        TextInput::make('cost')
                            ->label('Costo')
                            ->numeric()
                            ->prefix('$')
                            ->minValue(0),
                        TextInput::make('repair_title')
                            ->label('Título de reparación')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Textarea::make('work_description')
                            ->label('Trabajo realizado')
                            ->rows(4)
                            ->columnSpanFull(),
                        Textarea::make('materials_used')
                            ->label('Materiales usados')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
