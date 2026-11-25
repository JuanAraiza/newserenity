<?php

namespace App\Filament\Resources\RateSeasons\Pages;

use App\Filament\Resources\RateSeasons\RateSeasonResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRateSeason extends EditRecord
{
    protected static string $resource = RateSeasonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
