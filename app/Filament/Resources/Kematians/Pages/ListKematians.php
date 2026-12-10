<?php

namespace App\Filament\Resources\Kematians\Pages;

use App\Actions\RecordDeath;
use App\Filament\Resources\Kematians\KematianResource;
use App\Models\Kematian;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKematians extends ListRecords
{
    protected static string $resource = KematianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Catatan kematian dicatat lewat RecordDeath agar keanggotaan KK ikut diperbarui.
            CreateAction::make()
                ->using(fn (array $data): Kematian => app(RecordDeath::class)->execute($data)),
        ];
    }
}
