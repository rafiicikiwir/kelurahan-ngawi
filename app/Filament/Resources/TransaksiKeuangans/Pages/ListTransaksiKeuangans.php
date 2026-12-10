<?php

namespace App\Filament\Resources\TransaksiKeuangans\Pages;

use App\Actions\RecordTransaksi;
use App\Filament\Resources\TransaksiKeuangans\TransaksiKeuanganResource;
use App\Models\Kas;
use App\Models\TransaksiKeuangan;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTransaksiKeuangans extends ListRecords
{
    protected static string $resource = TransaksiKeuanganResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Transaksi dicatat lewat RecordTransaksi agar validasi kas & periode ikut dijalankan.
            CreateAction::make()
                ->using(function (array $data): TransaksiKeuangan {
                    $kas = Kas::query()->findOrFail($data['kas_id']);

                    return app(RecordTransaksi::class)->execute($kas, auth()->user(), $data);
                }),
        ];
    }
}
