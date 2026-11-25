<?php

namespace App\Filament\Widgets;

use App\Models\PropertyMaintenancePlan;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class MaintenanceDueTable extends TableWidget
{
    protected static ?string $heading = 'Mantenimientos vencidos o próximos (30 días)';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $today = now()->toDateString();
        $next30 = now()->addDays(30)->toDateString();

        return $table
            ->query(
                PropertyMaintenancePlan::query()
                    ->with(['property', 'assignedStaff'])
                    ->where('is_active', true)
                    ->whereNotNull('next_due_date')
                    ->whereDate('next_due_date', '<=', $next30)
                    ->orderBy('next_due_date')
            )
            ->columns([
                TextColumn::make('next_due_date')
                    ->label('Próximo mantenimiento')
                    ->date()
                    ->sortable()
                    ->color(fn (PropertyMaintenancePlan $record): string => $record->next_due_date && $record->next_due_date->toDateString() < $today ? 'danger' : 'warning'),
                TextColumn::make('property.name')
                    ->label('Propiedad')
                    ->searchable(),
                TextColumn::make('title')
                    ->label('Plan')
                    ->searchable(),
                TextColumn::make('assignedStaff.name')
                    ->label('Responsable')
                    ->placeholder('Sin asignar'),
                TextColumn::make('frequency_days')
                    ->label('Frecuencia (días)')
                    ->numeric(),
            ])
            ->defaultPaginationPageOption(10)
            ->paginated([10, 25, 50]);
    }
}
