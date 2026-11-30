<?php

namespace App\Filament\Resources\PropertyMaintenancePlans\Schemas;

use App\Models\PropertyMaintenancePlan;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PropertyMaintenancePlanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Plan')
                    ->columns(2)
                    ->components([
                        Select::make('property_id')
                            ->label('Propiedad')
                            ->relationship('property', 'name')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Select::make('assigned_staff_id')
                            ->label('Responsable')
                            ->relationship('assignedStaff', 'name')
                            ->searchable()
                            ->preload(),
                        TextInput::make('title')
                            ->label('Título')
                            ->required()
                            ->maxLength(255),
                        Select::make('maintenance_type')
                            ->label('Tipo')
                            ->options(PropertyMaintenancePlan::typeOptions())
                            ->default(PropertyMaintenancePlan::TYPE_PREVENTIVE)
                            ->required(),
                        TextInput::make('frequency_days')
                            ->label('Frecuencia (días)')
                            ->numeric()
                            ->minValue(1),
                        DatePicker::make('next_due_date')
                            ->label('Próximo mantenimiento'),
                        DatePicker::make('last_completed_at')
                            ->label('Último mantenimiento'),
                        Toggle::make('is_active')
                            ->label('Activo')
                            ->default(true)
                            ->required(),
                        Textarea::make('description')
                            ->label('Descripción')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
