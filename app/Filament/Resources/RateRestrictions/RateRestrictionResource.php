<?php

namespace App\Filament\Resources\RateRestrictions;

use App\Filament\Resources\RateRestrictions\Pages\CreateRateRestriction;
use App\Filament\Resources\RateRestrictions\Pages\EditRateRestriction;
use App\Filament\Resources\RateRestrictions\Pages\ListRateRestrictions;
use App\Filament\Resources\RateRestrictions\Schemas\RateRestrictionForm;
use App\Filament\Resources\RateRestrictions\Tables\RateRestrictionsTable;
use App\Models\RateRestriction;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class RateRestrictionResource extends Resource
{
    protected static ?string $model = RateRestriction::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedExclamationTriangle;

    protected static string|UnitEnum|null $navigationGroup = 'Tarifas';

    protected static ?int $navigationSort = 60;

    public static function form(Schema $schema): Schema
    {
        return RateRestrictionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RateRestrictionsTable::configure($table);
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
            'index' => ListRateRestrictions::route('/'),
            'create' => CreateRateRestriction::route('/create'),
            'edit' => EditRateRestriction::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'Restricción';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Restricciones';
    }
}
