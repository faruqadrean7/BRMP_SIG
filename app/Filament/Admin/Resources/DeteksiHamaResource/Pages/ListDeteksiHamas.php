<?php

namespace App\Filament\Admin\Resources\DeteksiHamaResource\Pages;

use App\Filament\Admin\Resources\DeteksiHamaResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDeteksiHamas extends ListRecords
{
    protected static string $resource = DeteksiHamaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
