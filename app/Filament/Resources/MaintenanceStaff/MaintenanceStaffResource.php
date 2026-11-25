<?php

namespace App\Filament\Resources\MaintenanceStaff;

use App\Filament\Resources\MaintenanceStaff\Pages\CreateMaintenanceStaff;
use App\Filament\Resources\MaintenanceStaff\Pages\EditMaintenanceStaff;
use App\Filament\Resources\MaintenanceStaff\Pages\ListMaintenanceStaff;
use App\Filament\Resources\MaintenanceStaff\Schemas\MaintenanceStaffForm;
use App\Filament\Resources\MaintenanceStaff\Tables\MaintenanceStaffTable;
use App\Models\MaintenanceStaff;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class MaintenanceStaffResource extends Resource
{
    protected static ?string $model = MaintenanceStaff::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static string|UnitEnum|null $navigationGroup = 'Operación';

    protected static ?int $navigationSort = 5;

    public static function form(Schema $schema): Schema
    {
        return MaintenanceStaffForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MaintenanceStaffTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMaintenanceStaff::route('/'),
            'create' => CreateMaintenanceStaff::route('/create'),
            'edit' => EditMaintenanceStaff::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'Personal de mantenimiento';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Personal de mantenimiento';
    }
}
