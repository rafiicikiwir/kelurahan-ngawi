<?php

namespace App\Filament\Resources\Agamas\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AgamaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Agama')
                ->schema([
                    TextInput::make('nama')
                        ->label('Nama Agama')
                        ->placeholder('Contoh: Islam, Kristen, dll.')
                        ->required()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true),
                ])
                ->columns(1),
        ]);
    }
}
