<?php

namespace App\Filament\Admin\Resources\VarietasKedelaiResource\Pages;

use App\Filament\Admin\Resources\VarietasKedelaiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListVarietasKedelai extends ListRecords
{
    protected static string $resource = VarietasKedelaiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
