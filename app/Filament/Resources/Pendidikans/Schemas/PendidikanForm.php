<?php

namespace App\Filament\Resources\Pendidikans\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PendidikanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Pendidikan')
                ->schema([
                    TextInput::make('nama')
                        ->label('Nama Jenjang Pendidikan')
                        ->placeholder('Contoh: SD, SMP, SMA, D3, S1, dll.')
                        ->required()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true),
                ])
                ->columns(1),
        ]);
    }
}
