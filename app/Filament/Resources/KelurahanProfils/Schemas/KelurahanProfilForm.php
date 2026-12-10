<?php

namespace App\Filament\Resources\KelurahanProfils\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class KelurahanProfilForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Kelurahan')
                ->schema([
                    TextInput::make('nama')
                        ->label('Nama Kelurahan')
                        ->placeholder('Contoh: Kelurahan Ngawi')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('kode')
                        ->label('Kode Kelurahan')
                        ->placeholder('Contoh: 35.21.01.1001')
                        ->required()
                        ->maxLength(50)
                        ->unique(ignoreRecord: true),
                    Textarea::make('alamat')
                        ->label('Alamat')
                        ->placeholder('Alamat kantor kelurahan')
                        ->required()
                        ->rows(3)
                        ->columnSpanFull(),
                ])
                ->columns(2),
            Section::make('Pejabat')
                ->schema([
                    TextInput::make('nama_lurah')
                        ->label('Nama Lurah')
                        ->placeholder('Nama lengkap lurah')
                        ->maxLength(255),
                    TextInput::make('nip_lurah')
                        ->label('NIP Lurah')
                        ->validationAttribute('NIP Lurah')
                        ->placeholder('NIP lurah')
                        ->maxLength(50),
                ])
                ->columns(2),
        ]);
    }
}
