<?php

namespace App\Filament\Resources\TransaksiKeuangans\Pages;

use App\Actions\RecordTransaksi;
use App\Filament\Resources\TransaksiKeuangans\TransaksiKeuanganResource;
use App\Models\Kas;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateTransaksiKeuangan extends CreateRecord
{
    protected static string $resource = TransaksiKeuanganResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $kas = Kas::query()->findOrFail($data['kas_id']);

        return app(RecordTransaksi::class)->execute($kas, auth()->user(), $data);
    }
}
