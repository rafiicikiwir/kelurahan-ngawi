<?php

namespace App\Filament\Resources\Rws\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RwForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data RW')
                ->schema([
                    TextInput::make('nomor')
                        ->label('Nomor RW')
                        ->placeholder('Contoh: 001')
                        ->helperText('Maksimal 3 digit angka')
                        ->required()
                        ->maxLength(3)
                        ->unique(ignoreRecord: true),
                ])
                ->columns(1),
        ]);
    }
}
