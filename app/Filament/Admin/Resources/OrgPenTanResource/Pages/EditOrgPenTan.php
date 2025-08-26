<?php

namespace App\Filament\Admin\Resources\OrgPenTanResource\Pages;

use App\Filament\Admin\Resources\OrgPenTanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditOrgPenTan extends EditRecord
{
    protected static string $resource = OrgPenTanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
