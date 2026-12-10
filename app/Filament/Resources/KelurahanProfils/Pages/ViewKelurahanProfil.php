<?php

namespace App\Filament\Resources\KelurahanProfils\Pages;

use App\Filament\Resources\KelurahanProfils\KelurahanProfilResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewKelurahanProfil extends ViewRecord
{
    protected static string $resource = KelurahanProfilResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
