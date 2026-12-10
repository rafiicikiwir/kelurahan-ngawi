<?php

namespace App\Filament\Resources\Kelahirans\Pages;

use App\Actions\RecordBirth;
use App\Filament\Resources\Kelahirans\KelahiranResource;
use App\Models\Kelahiran;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKelahirans extends ListRecords
{
    protected static string $resource = KelahiranResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Pemohon lahir dicatat lewat RecordBirth agar Penduduk + keanggotaan KK ikut terbentuk.
            CreateAction::make()
                ->using(fn (array $data): Kelahiran => app(RecordBirth::class)->execute($data)),
        ];
    }
}
