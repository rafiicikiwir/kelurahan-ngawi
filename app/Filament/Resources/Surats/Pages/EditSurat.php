<?php

namespace App\Filament\Resources\Surats\Pages;

use App\Filament\Resources\Surats\SuratResource;
use App\Models\Surat;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditSurat extends EditRecord
{
    protected static string $resource = SuratResource::class;

    public function mount(int|string $record): void
    {
        parent::mount($record);

        /** @var Surat $surat */
        $surat = $this->getRecord();

        if ($surat->nomor_surat !== null || $surat->status === 'terbit') {
            abort(403, 'Surat yang sudah terbit tidak dapat diubah.');
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
