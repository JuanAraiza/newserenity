<?php

namespace App\Filament\Resources\PropertyMaintenancePlans;

use App\Filament\Resources\PropertyMaintenancePlans\Pages\CreatePropertyMaintenancePlan;
use App\Filament\Resources\PropertyMaintenancePlans\Pages\EditPropertyMaintenancePlan;
use App\Filament\Resources\PropertyMaintenancePlans\Pages\ListPropertyMaintenancePlans;
use App\Filament\Resources\PropertyMaintenancePlans\Schemas\PropertyMaintenancePlanForm;
use App\Filament\Resources\PropertyMaintenancePlans\Tables\PropertyMaintenancePlansTable;
use App\Models\PropertyMaintenancePlan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class PropertyMaintenancePlanResource extends Resource
{
    protected static ?string $model = PropertyMaintenancePlan::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static string|UnitEnum|null $navigationGroup = 'Operación';

    protected static ?int $navigationSort = 6;

    public static function form(Schema $schema): Schema
    {
        return PropertyMaintenancePlanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PropertyMaintenancePlansTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPropertyMaintenancePlans::route('/'),
            'create' => CreatePropertyMaintenancePlan::route('/create'),
            'edit' => EditPropertyMaintenancePlan::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'Plan de mantenimiento';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Planes de mantenimiento';
    }
}
