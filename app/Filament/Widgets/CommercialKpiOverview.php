<?php

namespace App\Filament\Widgets;

use App\Models\Inquiry;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CommercialKpiOverview extends StatsOverviewWidget
{
    protected ?string $heading = 'Resumen comercial';

    protected function getStats(): array
    {
        $now = now();

        $inquiriesLast7Days = Inquiry::query()
            ->where('created_at', '>=', $now->copy()->subDays(7))
            ->count();

        $upcomingCheckIns30 = Inquiry::query()
            ->whereDate('travel_start_date', '>=', $now->toDateString())
            ->whereDate('travel_start_date', '<=', $now->copy()->addDays(30)->toDateString())
            ->count();

        $withTravelInfo = Inquiry::query()
            ->whereNotNull('travel_start_date')
            ->whereNotNull('travel_end_date')
            ->whereNotNull('travel_guests')
            ->count();

        return [
            Stat::make('Inquiries (7 días)', (string) $inquiriesLast7Days),
            Stat::make('Próximos check-in (30 días)', (string) $upcomingCheckIns30),
            Stat::make('Con datos de viaje', (string) $withTravelInfo),
        ];
    }
}
