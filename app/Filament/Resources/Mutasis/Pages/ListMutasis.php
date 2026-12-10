<?php

namespace App\Filament\Resources\Mutasis\Pages;

use App\Actions\RecordMutation;
use App\Filament\Resources\Mutasis\MutasiResource;
use App\Models\Mutasi;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMutasis extends ListRecords
{
    protected static string $resource = MutasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Mutasi dicatat lewat RecordMutation agar status penduduk & keanggotaan KK ikut berubah.
            CreateAction::make()
                ->using(fn (array $data): Mutasi => app(RecordMutation::class)->execute($data)),
        ];
    }
}
