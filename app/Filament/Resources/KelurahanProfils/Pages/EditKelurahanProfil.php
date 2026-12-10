<?php

namespace App\Filament\Resources\KelurahanProfils\Pages;

use App\Filament\Resources\KelurahanProfils\KelurahanProfilResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditKelurahanProfil extends EditRecord
{
    protected static string $resource = KelurahanProfilResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
