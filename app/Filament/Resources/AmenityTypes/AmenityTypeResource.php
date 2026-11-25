<?php

namespace App\Filament\Resources\AmenityTypes;

use App\Filament\Resources\AmenityTypes\Pages\CreateAmenityType;
use App\Filament\Resources\AmenityTypes\Pages\EditAmenityType;
use App\Filament\Resources\AmenityTypes\Pages\ListAmenityTypes;
use App\Filament\Resources\AmenityTypes\Schemas\AmenityTypeForm;
use App\Filament\Resources\AmenityTypes\Tables\AmenityTypesTable;
use App\Models\AmenityType;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AmenityTypeResource extends Resource
{
    protected static ?string $model = AmenityType::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static string|UnitEnum|null $navigationGroup = 'Catálogo';

    protected static ?int $navigationSort = 20;

    public static function form(Schema $schema): Schema
    {
        return AmenityTypeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AmenityTypesTable::configure($table);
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
            'index' => ListAmenityTypes::route('/'),
            'create' => CreateAmenityType::route('/create'),
            'edit' => EditAmenityType::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'Tipo de amenidad';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Tipos de amenidad';
    }
}
