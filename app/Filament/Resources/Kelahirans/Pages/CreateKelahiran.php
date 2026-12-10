<?php

namespace App\Filament\Resources\Kelahirans\Pages;

use App\Actions\RecordBirth;
use App\Filament\Resources\Kelahirans\KelahiranResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateKelahiran extends CreateRecord
{
    protected static string $resource = KelahiranResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        return app(RecordBirth::class)->execute($data);
    }
}
