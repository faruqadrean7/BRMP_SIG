<?php

namespace App\Filament\Admin\Resources\KomKedelaiResource\Pages;



use App\Filament\Admin\Resources\KomKedelaiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKomKedelai extends ListRecords
{
    protected static string $resource = KomKedelaiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
