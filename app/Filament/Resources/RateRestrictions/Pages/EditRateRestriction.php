<?php

namespace App\Filament\Resources\RateRestrictions\Pages;

use App\Filament\Resources\RateRestrictions\RateRestrictionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRateRestriction extends EditRecord
{
    protected static string $resource = RateRestrictionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
