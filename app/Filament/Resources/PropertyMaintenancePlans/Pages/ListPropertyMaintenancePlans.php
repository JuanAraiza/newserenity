<?php

namespace App\Filament\Resources\PropertyMaintenancePlans\Pages;

use App\Filament\Resources\PropertyMaintenancePlans\PropertyMaintenancePlanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPropertyMaintenancePlans extends ListRecords
{
    protected static string $resource = PropertyMaintenancePlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
