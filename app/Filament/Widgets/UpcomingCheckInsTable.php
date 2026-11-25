<?php

namespace App\Filament\Widgets;

use App\Models\Inquiry;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class UpcomingCheckInsTable extends TableWidget
{
    protected static ?string $heading = 'Próximos check-ins';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Inquiry::query()
                    ->with('property')
                    ->whereNotNull('travel_start_date')
                    ->whereDate('travel_start_date', '>=', now()->toDateString())
                    ->orderBy('travel_start_date')
            )
            ->columns([
                TextColumn::make('travel_start_date')
                    ->label('Check-in')
                    ->date()
                    ->sortable(),
                TextColumn::make('travel_end_date')
                    ->label('Check-out')
                    ->date()
                    ->sortable(),
                TextColumn::make('travel_guests')
                    ->label('Huéspedes')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('property.name')
                    ->label('Propiedad')
                    ->searchable(),
                TextColumn::make('name')
                    ->label('Cliente')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('phone')
                    ->label('Teléfono')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label('Inquiry')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Filter::make('travel_range')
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
                                fn (Builder $query, $date): Builder => $query->whereDate('travel_start_date', '<=', $date),
                            );
                    }),
            ])
            ->defaultPaginationPageOption(10);
    }
}
