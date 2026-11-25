<?php

namespace App\Filament\Resources\Inquiries\Schemas;

use App\Models\Inquiry;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class InquiryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('property_id')
                    ->label('Propiedad')
                    ->relationship('property', 'name')
                    ->searchable()
                    ->preload(),
                TextInput::make('name')
                    ->label('Nombre')
                    ->required()
                    ->maxLength(120),
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required()
                    ->maxLength(150),
                TextInput::make('phone')
                    ->label('Teléfono')
                    ->maxLength(50),
                DatePicker::make('travel_start_date')
                    ->label('Inicio de viaje'),
                DatePicker::make('travel_end_date')
                    ->label('Fin de viaje')
                    ->rule('after_or_equal:travel_start_date'),
                TextInput::make('travel_guests')
                    ->label('Huéspedes')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(50),
                Select::make('status')
                    ->label('Estado comercial')
                    ->options(Inquiry::statusOptions())
                    ->default(Inquiry::STATUS_NEW)
                    ->required(),
                Textarea::make('closed_reason')
                    ->label('Motivo de cierre')
                    ->rows(3)
                    ->visible(fn ($get): bool => $get('status') === Inquiry::STATUS_CLOSED)
                    ->columnSpanFull(),
                DateTimePicker::make('contacted_at')
                    ->label('Contactado en')
                    ->native(false)
                    ->displayFormat('d/m/Y H:i')
                    ->seconds(false)
                    ->disabled()
                    ->dehydrated(false),
                DateTimePicker::make('closed_at')
                    ->label('Cerrado en')
                    ->native(false)
                    ->displayFormat('d/m/Y H:i')
                    ->seconds(false)
                    ->disabled()
                    ->dehydrated(false),
                Placeholder::make('status_timeline')
                    ->label('Historial comercial')
                    ->content(function (?Inquiry $record): HtmlString|string {
                        if (! $record?->exists) {
                            return 'El historial se mostrará cuando se guarde el inquiry.';
                        }

                        $timeline = $record->statusChanges()->with('changedBy')->get();

                        if ($timeline->isEmpty()) {
                            return 'Todavía no hay eventos de cambio de estado.';
                        }

                        $items = $timeline->map(function ($change): string {
                            $fromStatus = filled($change->from_status)
                                ? (Inquiry::statusOptions()[$change->from_status] ?? $change->from_status)
                                : 'Sin estado previo';
                            $toStatus = Inquiry::statusOptions()[$change->to_status] ?? $change->to_status;
                            $changedBy = e($change->changedBy?->name ?? 'Sistema');
                            $changedAt = $change->changed_at?->format('d/m/Y H:i') ?? '—';
                            $reason = filled($change->closed_reason)
                                ? ' | Motivo: ' . e($change->closed_reason)
                                : '';

                            return "<li>{$changedAt} · {$fromStatus} → {$toStatus} · Por: {$changedBy}{$reason}</li>";
                        })->implode('');

                        return new HtmlString(
                            "<ul class='list-disc ps-5 space-y-1'>{$items}</ul>"
                        );
                    })
                    ->columnSpanFull(),
                Textarea::make('message')
                    ->label('Mensaje')
                    ->rows(4)
                    ->columnSpanFull(),
                TextInput::make('source')
                    ->label('Origen')
                    ->maxLength(255),
                TextInput::make('ip_address')
                    ->label('IP')
                    ->maxLength(45),
            ]);
    }
}
