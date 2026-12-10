<?php

namespace App\Filament\Resources\Surats\Pages;

use App\Actions\SubmitSurat;
use App\Filament\Resources\Surats\SuratResource;
use App\Models\Surat;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;

class CreateSurat extends CreateRecord
{
    protected static string $resource = SuratResource::class;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $jenisSuratId = (int) $data['jenis_surat_id'];
        /** @var User $user */
        $user = auth()->user();
        $surat = app(SubmitSurat::class)->execute([
            'jenis_surat_id' => $jenisSuratId,
            'pemohon_id' => (int) $data['pemohon_id'],
            'keperluan' => $data['keperluan'],
            'data_tambahan' => $data['data_tambahan'] ?? null,
        ], $user);

        return $surat->only([
            'jenis_surat_id',
            'level',
            'pemohon_id',
            'rt_id',
            'keperluan',
            'data_tambahan',
            'status',
            'verifikasi_token',
            'dibuat_oleh',
        ]);
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    /**
     * SubmitSurat sudah menyimpan record, jadi lewati penyimpanan bawaan.
     */
    protected function handleRecordCreation(array $data): Surat
    {
        return Surat::query()->where('verifikasi_token', $data['verifikasi_token'])->firstOrFail();
    }
}
