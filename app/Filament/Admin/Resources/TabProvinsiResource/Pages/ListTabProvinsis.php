<?php

namespace App\Filament\Admin\Resources\TabProvinsiResource\Pages;

use App\Filament\Admin\Resources\TabProvinsiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTabProvinsi extends ListRecords
{
    protected static string $resource = TabProvinsiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
