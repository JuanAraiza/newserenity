<?php

namespace App\Filament\Resources\RateSeasons\Pages;

use App\Filament\Resources\RateSeasons\RateSeasonResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRateSeasons extends ListRecords
{
    protected static string $resource = RateSeasonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
