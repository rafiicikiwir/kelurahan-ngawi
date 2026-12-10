<?php

namespace App\Filament\Resources\Surats\Pages;

use App\Actions\SubmitSurat;
use App\Filament\Resources\Surats\SuratResource;
use App\Models\Surat;
use App\Models\User;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSurats extends ListRecords
{
    protected static string $resource = SuratResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Pengajuan dicatat lewat SubmitSurat agar level, status, dan token terisi otomatis.
            CreateAction::make()
                ->label('Buat Pengajuan Surat')
                ->icon('heroicon-o-plus')
                ->using(function (array $data): Surat {
                    /** @var User $user */
                    $user = auth()->user();

                    return app(SubmitSurat::class)->execute([
                        'jenis_surat_id' => (int) $data['jenis_surat_id'],
                        'pemohon_id' => (int) $data['pemohon_id'],
                        'keperluan' => $data['keperluan'],
                        'data_tambahan' => $data['data_tambahan'] ?? null,
                    ], $user);
                }),
        ];
    }
}
