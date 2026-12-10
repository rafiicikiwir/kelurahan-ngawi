<?php

namespace App\Filament\Resources\Kelahirans\Pages;

use App\Filament\Resources\Kelahirans\KelahiranResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewKelahiran extends ViewRecord
{
    protected static string $resource = KelahiranResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
