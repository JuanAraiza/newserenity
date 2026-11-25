<?php

namespace App\Filament\Resources\RateSeasons;

use App\Filament\Resources\RateSeasons\Pages\CreateRateSeason;
use App\Filament\Resources\RateSeasons\Pages\EditRateSeason;
use App\Filament\Resources\RateSeasons\Pages\ListRateSeasons;
use App\Filament\Resources\RateSeasons\Schemas\RateSeasonForm;
use App\Filament\Resources\RateSeasons\Tables\RateSeasonsTable;
use App\Models\RateSeason;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class RateSeasonResource extends Resource
{
    protected static ?string $model = RateSeason::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static string|UnitEnum|null $navigationGroup = 'Tarifas';

    protected static ?int $navigationSort = 50;

    public static function form(Schema $schema): Schema
    {
        return RateSeasonForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RateSeasonsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRateSeasons::route('/'),
            'create' => CreateRateSeason::route('/create'),
            'edit' => EditRateSeason::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'Temporada';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Temporadas';
    }
}
