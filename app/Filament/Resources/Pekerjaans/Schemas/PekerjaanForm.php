<?php

namespace App\Filament\Resources\Pekerjaans\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PekerjaanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Pekerjaan')
                ->schema([
                    TextInput::make('nama')
                        ->label('Nama Pekerjaan')
                        ->placeholder('Contoh: Petani, Pedagang, PNS, dll.')
                        ->required()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true),
                ])
                ->columns(1),
        ]);
    }
}
