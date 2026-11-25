<?php

namespace App\Filament\Resources\MaintenanceStaff\Pages;

use App\Filament\Resources\MaintenanceStaff\MaintenanceStaffResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMaintenanceStaff extends EditRecord
{
    protected static string $resource = MaintenanceStaffResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
