<?php

namespace App\Filament\Resources\Kematians\Pages;

use App\Filament\Resources\Kematians\KematianResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewKematian extends ViewRecord
{
    protected static string $resource = KematianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
