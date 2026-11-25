<?php

namespace App\Filament\Resources\RateRestrictions\Pages;

use App\Filament\Resources\RateRestrictions\RateRestrictionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRateRestrictions extends ListRecords
{
    protected static string $resource = RateRestrictionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
