<?php

namespace App\Filament\Resources\KelurahanProfils\Pages;

use App\Filament\Resources\KelurahanProfils\KelurahanProfilResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKelurahanProfils extends ListRecords
{
    protected static string $resource = KelurahanProfilResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
