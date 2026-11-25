<?php

namespace App\Filament\Widgets;

use App\Models\PropertyMaintenancePlan;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MaintenanceDueOverview extends StatsOverviewWidget
{
    protected ?string $heading = 'Alertas de mantenimiento';

    protected function getStats(): array
    {
        $today = now()->startOfDay();

        $baseQuery = PropertyMaintenancePlan::query()
            ->where('is_active', true)
            ->whereNotNull('next_due_date');

        $overdue = (clone $baseQuery)
            ->whereDate('next_due_date', '<', $today->toDateString())
            ->count();

        $next7 = (clone $baseQuery)
            ->whereBetween('next_due_date', [
                $today->toDateString(),
                $today->copy()->addDays(7)->toDateString(),
            ])
            ->count();

        $next15 = (clone $baseQuery)
            ->whereBetween('next_due_date', [
                $today->toDateString(),
                $today->copy()->addDays(15)->toDateString(),
            ])
            ->count();

        $next30 = (clone $baseQuery)
            ->whereBetween('next_due_date', [
                $today->toDateString(),
                $today->copy()->addDays(30)->toDateString(),
            ])
            ->count();

        return [
            Stat::make('Vencidos', (string) $overdue)
                ->description('Mantenimientos pendientes')
                ->color($overdue > 0 ? 'danger' : 'success'),
            Stat::make('Próximos 7 días', (string) $next7)
                ->color('warning'),
            Stat::make('Próximos 15 días', (string) $next15)
                ->color('info'),
            Stat::make('Próximos 30 días', (string) $next30)
                ->color('gray'),
        ];
    }
}
