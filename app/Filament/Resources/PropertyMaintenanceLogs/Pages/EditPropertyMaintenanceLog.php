<?php

namespace App\Filament\Resources\PropertyMaintenanceLogs\Pages;

use App\Filament\Resources\PropertyMaintenanceLogs\PropertyMaintenanceLogResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPropertyMaintenanceLog extends EditRecord
{
    protected static string $resource = PropertyMaintenanceLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
