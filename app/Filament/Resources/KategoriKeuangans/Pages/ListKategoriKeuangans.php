<?php

namespace App\Filament\Resources\KategoriKeuangans\Pages;

use App\Filament\Resources\KategoriKeuangans\KategoriKeuanganResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKategoriKeuangans extends ListRecords
{
    protected static string $resource = KategoriKeuanganResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
