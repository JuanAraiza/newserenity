<?php

namespace App\Filament\Widgets;

use App\Models\Inquiry;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class NewInquiriesTable extends TableWidget
{
    protected static ?string $heading = 'Inquiries nuevos';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Inquiry::query()
                    ->with('property')
                    ->where('status', Inquiry::STATUS_NEW)
                    ->latest('created_at')
            )
            ->columns([
                TextColumn::make('created_at')
                    ->label('Recibido')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('property.name')
                    ->label('Propiedad')
                    ->searchable(),
                TextColumn::make('name')
                    ->label('Cliente')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),
                TextColumn::make('phone')
                    ->label('Teléfono')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('travel_start_date')
                    ->label('Check-in')
                    ->date(),
                TextColumn::make('travel_guests')
                    ->label('Huéspedes')
                    ->numeric(),
            ])
            ->filters([
                SelectFilter::make('quick_window')
                    ->label('Ventana rápida')
                    ->options([
                        'today' => 'Hoy',
                        'next_7_days' => 'Próximos 7 días',
                        'this_month' => 'Este mes',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return match ($data['value'] ?? null) {
                            'today' => $query->whereDate('travel_start_date', now()->toDateString()),
                            'next_7_days' => $query
                                ->whereDate('travel_start_date', '>=', now()->toDateString())
                                ->whereDate('travel_start_date', '<=', now()->copy()->addDays(7)->toDateString()),
                            'this_month' => $query
                                ->whereBetween('travel_start_date', [
                                    now()->copy()->startOfMonth()->toDateString(),
                                    now()->copy()->endOfMonth()->toDateString(),
                                ]),
                            default => $query,
                        };
                    }),
            ])
            ->recordActions([
                Action::make('mark_contacted')
                    ->label('Marcar contactado')
                    ->color('info')
                    ->action(fn (Inquiry $record): bool => $record->update(['status' => Inquiry::STATUS_CONTACTED])),
                Action::make('mark_closed')
                    ->label('Marcar cerrado')
                    ->color('success')
                    ->action(fn (Inquiry $record): bool => $record->update(['status' => Inquiry::STATUS_CLOSED])),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('mark_visible_contacted')
                        ->label('Marcar visibles como contactados')
                        ->color('info')
                        ->requiresConfirmation()
                        ->action(function (Collection $records): void {
                            $records->each(
                                fn (Inquiry $record): bool => $record->update(['status' => Inquiry::STATUS_CONTACTED])
                            );
                        })
                        ->deselectRecordsAfterCompletion(),
                    BulkAction::make('mark_visible_closed')
                        ->label('Marcar visibles como cerrados')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function (Collection $records): void {
                            $records->each(
                                fn (Inquiry $record): bool => $record->update(['status' => Inquiry::STATUS_CLOSED])
                            );
                        })
                        ->deselectRecordsAfterCompletion(),
                ]),
            ])
            ->defaultPaginationPageOption(10)
            ->paginated([10, 25, 50]);
    }
}
