<?php

namespace App\Filament\Resources\PropertyMaintenancePlans\Pages;

use App\Filament\Resources\PropertyMaintenancePlans\PropertyMaintenancePlanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPropertyMaintenancePlan extends EditRecord
{
    protected static string $resource = PropertyMaintenancePlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
