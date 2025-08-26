<?php

namespace App\Filament\Admin\Resources\VarietasKacangHijauResource\Pages;

use App\Filament\Admin\Resources\VarietasKacangHijauResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditVarietasKacangHijau extends EditRecord
{
    protected static string $resource = VarietasKacangHijauResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
