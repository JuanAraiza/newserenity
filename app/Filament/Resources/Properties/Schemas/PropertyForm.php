<?php

namespace App\Filament\Resources\Properties\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PropertyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información general')
                    ->columns(2)
                    ->components([
                        TextInput::make('legacy_id')
                            ->label('Legacy ID')
                            ->numeric(),
                        Select::make('location_id')
                            ->label('Ubicación')
                            ->relationship('location', 'name')
                            ->searchable()
                            ->preload(),
                        TextInput::make('name')
                            ->label('Nombre')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        TextInput::make('youtube_url')
                            ->label('YouTube URL')
                            ->url(),
                        Select::make('amenities')
                            ->label('Amenidades')
                            ->relationship('amenities', 'name')
                            ->multiple()
                            ->preload()
                            ->searchable(),
                    ]),
                Section::make('Capacidad y precios')
                    ->columns(3)
                    ->components([
                        TextInput::make('bedrooms')
                            ->label('Habitaciones')
                            ->numeric()
                            ->minValue(0),
                        TextInput::make('bathrooms')
                            ->label('Baños')
                            ->numeric()
                            ->minValue(0),
                        TextInput::make('half_bathrooms')
                            ->label('Medios baños')
                            ->numeric()
                            ->minValue(0),
                        TextInput::make('guests')
                            ->label('Ocupantes')
                            ->numeric()
                            ->minValue(0),
                        TextInput::make('price_daily')
                            ->label('Precio diario')
                            ->numeric()
                            ->prefix('$')
                            ->minValue(0),
                        TextInput::make('price_weekly')
                            ->label('Precio semanal')
                            ->numeric()
                            ->prefix('$')
                            ->minValue(0),
                    ]),
                Section::make('Contenido')
                    ->components([
                        Textarea::make('short_description')
                            ->label('Descripción corta')
                            ->rows(3)
                            ->columnSpanFull(),
                        Textarea::make('description')
                            ->label('Descripción')
                            ->rows(8)
                            ->columnSpanFull(),
                    ]),
                Section::make('Mapa y publicación')
                    ->columns(2)
                    ->components([
                        TextInput::make('map_lat')
                            ->label('Latitud')
                            ->numeric(),
                        TextInput::make('map_lng')
                            ->label('Longitud')
                            ->numeric(),
                        Toggle::make('show_map')
                            ->label('Mostrar mapa')
                            ->default(true)
                            ->required(),
                        Toggle::make('show_availability')
                            ->label('Mostrar disponibilidad')
                            ->default(true)
                            ->required(),
                        Toggle::make('is_featured')
                            ->label('Destacada')
                            ->default(false)
                            ->required(),
                        Toggle::make('is_published')
                            ->label('Publicada')
                            ->default(false)
                            ->required(),
                        Toggle::make('is_long_term')
                            ->label('Long term')
                            ->default(false)
                            ->required(),
                    ]),
                Section::make('SEO')
                    ->components([
                        TextInput::make('meta_title')
                            ->label('Meta title')
                            ->maxLength(255),
                        Textarea::make('meta_description')
                            ->label('Meta description')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
