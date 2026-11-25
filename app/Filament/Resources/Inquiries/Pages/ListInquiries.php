<?php

namespace App\Filament\Resources\Inquiries\Pages;

use App\Filament\Resources\Inquiries\InquiryResource;
use App\Filament\Resources\Inquiries\Widgets\InquiriesCommercialSummary;
use App\Models\Inquiry;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\DatePicker;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListInquiries extends ListRecords
{
    protected static string $resource = InquiryResource::class;

    public ?string $summaryFrom = null;

    public ?string $summaryUntil = null;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('set_summary_range')
                ->label('Rango resumen')
                ->icon('heroicon-o-funnel')
                ->form([
                    DatePicker::make('from')
                        ->label('Desde')
                        ->default(fn (): ?string => $this->summaryFrom),
                    DatePicker::make('until')
                        ->label('Hasta')
                        ->default(fn (): ?string => $this->summaryUntil)
                        ->rule('after_or_equal:from'),
                ])
                ->action(function (array $data): void {
                    $this->summaryFrom = $data['from'] ?? null;
                    $this->summaryUntil = $data['until'] ?? null;
                }),
            Action::make('export_commercial_summary_csv')
                ->label('Exportar resumen comercial CSV')
                ->icon('heroicon-o-chart-bar-square')
                ->form([
                    DatePicker::make('from')
                        ->label('Desde')
                        ->default(fn (): ?string => $this->summaryFrom),
                    DatePicker::make('until')
                        ->label('Hasta')
                        ->default(fn (): ?string => $this->summaryUntil)
                        ->rule('after_or_equal:from'),
                ])
                ->action(fn (array $data): StreamedResponse => $this->exportCommercialSummaryCsv($data)),
            Action::make('export_csv')
                ->label('Exportar CSV')
                ->icon('heroicon-o-arrow-down-tray')
                ->action(fn (): StreamedResponse => $this->exportFilteredCsv()),
            CreateAction::make(),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            InquiriesCommercialSummary::class,
        ];
    }

    public function getWidgetData(): array
    {
        return [
            'summaryFrom' => $this->summaryFrom,
            'summaryUntil' => $this->summaryUntil,
        ];
    }

    public function getHeaderWidgetsColumns(): int | array
    {
        return 1;
    }

    /**
     * @param  array{from?: string|null, until?: string|null}  $data
     */
    public function exportCommercialSummaryCsv(array $data = []): StreamedResponse
    {
        $from = filled($data['from'] ?? null) ? Carbon::parse($data['from'])->startOfDay() : null;
        $until = filled($data['until'] ?? null) ? Carbon::parse($data['until'])->endOfDay() : null;

        $baseQuery = Inquiry::query()
            ->when($from, fn (Builder $query): Builder => $query->where('created_at', '>=', $from))
            ->when($until, fn (Builder $query): Builder => $query->where('created_at', '<=', $until));

        $total = (clone $baseQuery)->count();
        $newCount = (clone $baseQuery)->where('status', Inquiry::STATUS_NEW)->count();
        $contactedCount = (clone $baseQuery)->where('status', Inquiry::STATUS_CONTACTED)->count();
        $closedCount = (clone $baseQuery)->where('status', Inquiry::STATUS_CLOSED)->count();

        $conversionRate = $total > 0 ? round(($closedCount / $total) * 100, 2) : 0.0;

        $fileName = 'inquiries-commercial-summary-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($from, $until, $total, $newCount, $contactedCount, $closedCount, $conversionRate): void {
            $output = fopen('php://output', 'w');

            fputcsv($output, [
                'Desde',
                'Hasta',
                'Total',
                'Nuevos',
                'Contactados',
                'Cerrados',
                'Tasa conversion %',
                'Generado en',
            ]);

            fputcsv($output, [
                $from?->format('Y-m-d'),
                $until?->format('Y-m-d'),
                $total,
                $newCount,
                $contactedCount,
                $closedCount,
                $conversionRate,
                now()->format('Y-m-d H:i:s'),
            ]);

            fclose($output);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportFilteredCsv(): StreamedResponse
    {
        $query = $this->getTableQueryForExport();

        return $this->streamCsvFromQuery($query, 'inquiries');
    }

    /**
     * @param  array<int, int|string>  $selectedIds
     */
    public function exportSelectedCsv(array $selectedIds): StreamedResponse
    {
        $query = Inquiry::query()->whereIn('id', $selectedIds);

        return $this->streamCsvFromQuery($query, 'inquiries-selected');
    }

    protected function streamCsvFromQuery(Builder $query, string $prefix): StreamedResponse
    {
        $fileName = $prefix . '-' . now()->format('Ymd-His') . '.csv';

        $query->with(['property:id,name', 'statusUpdatedBy:id,name']);

        return response()->streamDownload(function () use ($query): void {
            $output = fopen('php://output', 'w');

            fputcsv($output, [
                'ID',
                'Recibido',
                'Propiedad',
                'Nombre',
                'Email',
                'Telefono',
                'Estado',
                'Viaje inicio',
                'Viaje fin',
                'Huespedes',
                'Contactado en',
                'Cerrado en',
                'Motivo cierre',
                'Actualizado por',
                'Origen',
            ]);

            foreach ($query->cursor() as $inquiry) {
                fputcsv($output, [
                    $inquiry->id,
                    $inquiry->created_at?->format('Y-m-d H:i:s'),
                    $inquiry->property?->name,
                    $inquiry->name,
                    $inquiry->email,
                    $inquiry->phone,
                    Inquiry::statusOptions()[$inquiry->status] ?? $inquiry->status,
                    $inquiry->travel_start_date?->format('Y-m-d'),
                    $inquiry->travel_end_date?->format('Y-m-d'),
                    $inquiry->travel_guests,
                    $inquiry->contacted_at?->format('Y-m-d H:i:s'),
                    $inquiry->closed_at?->format('Y-m-d H:i:s'),
                    $inquiry->closed_reason,
                    $inquiry->statusUpdatedBy?->name,
                    $inquiry->source,
                ]);
            }

            fclose($output);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
