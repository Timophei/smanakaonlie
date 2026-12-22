<?php

namespace App\Filament\Resources\VillageStatusResource\Pages;

use App\Filament\Resources\VillageStatusResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageVillageStatuses extends ManageRecords
{
    protected static string $resource = VillageStatusResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()];
    }
}
