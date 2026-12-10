<?php

namespace App\Filament\Resources\Kematians\Pages;

use App\Actions\RecordDeath;
use App\Filament\Resources\Kematians\KematianResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateKematian extends CreateRecord
{
    protected static string $resource = KematianResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        return app(RecordDeath::class)->execute($data);
    }
}
