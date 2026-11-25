<?php

namespace App\Filament\Resources\Inquiries\Tables;

use App\Models\Inquiry;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InquiriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->label('Recibido')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('property.name')
                    ->label('Propiedad')
                    ->searchable(),
                TextColumn::make('name')
                    ->label('Nombre')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),
                TextColumn::make('phone')
                    ->label('Teléfono')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('travel_start_date')
                    ->label('Viaje inicio')
                    ->date()
                    ->sortable(),
                TextColumn::make('travel_end_date')
                    ->label('Viaje fin')
                    ->date()
                    ->sortable(),
                TextColumn::make('travel_guests')
                    ->label('Huéspedes')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => Inquiry::statusOptions()[$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        Inquiry::STATUS_NEW => 'warning',
                        Inquiry::STATUS_CONTACTED => 'info',
                        Inquiry::STATUS_CLOSED => 'success',
                        default => 'gray',
                    }),
                TextColumn::make('contacted_at')
                    ->label('Contactado en')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('closed_at')
                    ->label('Cerrado en')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('statusUpdatedBy.name')
                    ->label('Actualizado por')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('closed_reason')
                    ->label('Motivo cierre')
                    ->limit(50)
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('source')
                    ->label('Origen')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('property_id')
                    ->label('Propiedad')
                    ->relationship('property', 'name')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('status')
                    ->label('Estado')
                    ->options(Inquiry::statusOptions()),
                SelectFilter::make('status_updated_by')
                    ->label('Actualizado por')
                    ->relationship('statusUpdatedBy', 'name')
                    ->searchable()
                    ->preload(),
                Filter::make('travel_date_range')
                    ->label('Rango de viaje')
                    ->form([
                        DatePicker::make('from')->label('Desde'),
                        DatePicker::make('until')->label('Hasta'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'] ?? null,
                                fn (Builder $query, $date): Builder => $query->whereDate('travel_start_date', '>=', $date),
                            )
                            ->when(
                                $data['until'] ?? null,
                                fn (Builder $query, $date): Builder => $query->whereDate('travel_end_date', '<=', $date),
                            );
                    }),
                Filter::make('status_change_range')
                    ->label('Cambio de estado')
                    ->form([
                        DatePicker::make('from')->label('Desde'),
                        DatePicker::make('until')->label('Hasta'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        if (blank($data['from'] ?? null) && blank($data['until'] ?? null)) {
                            return $query;
                        }

                        return $query->whereHas('statusChanges', function (Builder $statusChangesQuery) use ($data): void {
                            $statusChangesQuery
                                ->when(
                                    $data['from'] ?? null,
                                    fn (Builder $statusChangesQuery, $date): Builder => $statusChangesQuery->whereDate('changed_at', '>=', $date),
                                )
                                ->when(
                                    $data['until'] ?? null,
                                    fn (Builder $statusChangesQuery, $date): Builder => $statusChangesQuery->whereDate('changed_at', '<=', $date),
                                );
                        });
                    }),
                Filter::make('has_travel_info')
                    ->label('Con info de viaje')
                    ->query(fn (Builder $query): Builder => $query->whereNotNull('travel_start_date')->whereNotNull('travel_end_date')),
            ])
            ->recordActions([
                Action::make('mark_new')
                    ->label('Marcar nuevo')
                    ->color('warning')
                    ->visible(fn (Inquiry $record): bool => $record->status !== Inquiry::STATUS_NEW)
                    ->action(fn (Inquiry $record): bool => $record->update(['status' => Inquiry::STATUS_NEW])),
                Action::make('mark_contacted')
                    ->label('Marcar contactado')
                    ->color('info')
                    ->visible(fn (Inquiry $record): bool => $record->status !== Inquiry::STATUS_CONTACTED)
                    ->action(fn (Inquiry $record): bool => $record->update(['status' => Inquiry::STATUS_CONTACTED])),
                Action::make('mark_closed')
                    ->label('Marcar cerrado')
                    ->color('success')
                    ->visible(fn (Inquiry $record): bool => $record->status !== Inquiry::STATUS_CLOSED)
                    ->form([
                        Textarea::make('closed_reason')
                            ->label('Motivo de cierre')
                            ->required()
                            ->maxLength(2000),
                    ])
                    ->action(fn (Inquiry $record, array $data): bool => $record->update([
                        'status' => Inquiry::STATUS_CLOSED,
                        'closed_reason' => $data['closed_reason'],
                    ])),
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('export_selected_csv')
                        ->label('Exportar seleccionados CSV')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->action(function (Collection $records, $livewire): StreamedResponse {
                            return $livewire->exportSelectedCsv($records->modelKeys());
                        }),
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
