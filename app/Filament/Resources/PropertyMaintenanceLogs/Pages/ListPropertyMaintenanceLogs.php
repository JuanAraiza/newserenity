<?php

namespace App\Filament\Resources\PropertyMaintenanceLogs\Pages;

use App\Filament\Resources\PropertyMaintenanceLogs\PropertyMaintenanceLogResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPropertyMaintenanceLogs extends ListRecords
{
    protected static string $resource = PropertyMaintenanceLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
