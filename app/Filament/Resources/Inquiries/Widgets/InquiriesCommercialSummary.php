<?php

namespace App\Filament\Resources\Inquiries\Widgets;

use App\Models\Inquiry;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class InquiriesCommercialSummary extends StatsOverviewWidget
{
    protected ?string $heading = 'Resumen comercial en pantalla';

    public ?string $summaryFrom = null;

    public ?string $summaryUntil = null;

    protected function getStats(): array
    {
        $from = filled($this->summaryFrom) ? Carbon::parse($this->summaryFrom)->startOfDay() : null;
        $until = filled($this->summaryUntil) ? Carbon::parse($this->summaryUntil)->endOfDay() : null;

        $baseQuery = Inquiry::query()
            ->when($from, fn (Builder $query): Builder => $query->where('created_at', '>=', $from))
            ->when($until, fn (Builder $query): Builder => $query->where('created_at', '<=', $until));

        $total = (clone $baseQuery)->count();
        $newCount = (clone $baseQuery)->where('status', Inquiry::STATUS_NEW)->count();
        $contactedCount = (clone $baseQuery)->where('status', Inquiry::STATUS_CONTACTED)->count();
        $closedCount = (clone $baseQuery)->where('status', Inquiry::STATUS_CLOSED)->count();

        $conversionRate = $total > 0 ? round(($closedCount / $total) * 100, 2) : 0.0;

        return [
            Stat::make('Total inquiries', (string) $total),
            Stat::make('Nuevos', (string) $newCount),
            Stat::make('Contactados', (string) $contactedCount),
            Stat::make('Cerrados', (string) $closedCount),
            Stat::make('Tasa de conversión', $conversionRate . '%'),
        ];
    }
}
