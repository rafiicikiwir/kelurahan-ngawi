<?php

namespace App\Filament\Resources\Mutasis\Pages;

use App\Actions\RecordMutation;
use App\Filament\Resources\Mutasis\MutasiResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateMutasi extends CreateRecord
{
    protected static string $resource = MutasiResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        return app(RecordMutation::class)->execute($data);
    }
}
