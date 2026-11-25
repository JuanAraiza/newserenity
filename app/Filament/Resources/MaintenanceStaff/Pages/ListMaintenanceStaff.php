<?php

namespace App\Filament\Resources\MaintenanceStaff\Pages;

use App\Filament\Resources\MaintenanceStaff\MaintenanceStaffResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMaintenanceStaff extends ListRecords
{
    protected static string $resource = MaintenanceStaffResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
