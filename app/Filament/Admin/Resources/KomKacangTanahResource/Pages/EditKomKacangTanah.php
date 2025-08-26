<?php

namespace App\Filament\Admin\Resources\KomKacangTanahResource\Pages;

use App\Filament\Admin\Resources\KomKacangTanahResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKomKacangTanah extends EditRecord
{
    protected static string $resource = KomKacangTanahResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
