<?php

namespace App\Filament\Resources\PropertyMaintenanceLogs;

use App\Filament\Resources\PropertyMaintenanceLogs\Pages\CreatePropertyMaintenanceLog;
use App\Filament\Resources\PropertyMaintenanceLogs\Pages\EditPropertyMaintenanceLog;
use App\Filament\Resources\PropertyMaintenanceLogs\Pages\ListPropertyMaintenanceLogs;
use App\Filament\Resources\PropertyMaintenanceLogs\Schemas\PropertyMaintenanceLogForm;
use App\Filament\Resources\PropertyMaintenanceLogs\Tables\PropertyMaintenanceLogsTable;
use App\Models\PropertyMaintenanceLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class PropertyMaintenanceLogResource extends Resource
{
    protected static ?string $model = PropertyMaintenanceLog::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-wrench-screwdriver';

    protected static string|UnitEnum|null $navigationGroup = 'Operación';

    protected static ?int $navigationSort = 7;

    public static function form(Schema $schema): Schema
    {
        return PropertyMaintenanceLogForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PropertyMaintenanceLogsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPropertyMaintenanceLogs::route('/'),
            'create' => CreatePropertyMaintenanceLog::route('/create'),
            'edit' => EditPropertyMaintenanceLog::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'Registro de mantenimiento';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Registros de mantenimiento';
    }
}
