<?php

namespace App\Filament\Resources\Pendidikans\Pages;

use App\Filament\Resources\Pendidikans\PendidikanResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPendidikan extends ViewRecord
{
    protected static string $resource = PendidikanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
