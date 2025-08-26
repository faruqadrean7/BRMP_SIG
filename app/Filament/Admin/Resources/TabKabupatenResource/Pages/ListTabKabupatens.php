<?php

namespace App\Filament\Admin\Resources\TabKabupatenResource\Pages;

use App\Filament\Admin\Resources\TabKabupatenResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTabKabupaten extends ListRecords
{
    protected static string $resource = TabKabupatenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
