<?php

namespace App\Filament\Admin\Resources\OrgPenTanResource\Pages;

use App\Filament\Admin\Resources\OrgPenTanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListOrgPenTan extends ListRecords
{
    protected static string $resource = OrgPenTanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
