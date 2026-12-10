<?php

namespace App\Filament\Resources\KelurahanProfils\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class KelurahanProfilInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Kelurahan')
                ->schema([
                    TextEntry::make('nama')
                        ->label('Nama Kelurahan'),
                    TextEntry::make('kode')
                        ->label('Kode Kelurahan'),
                    TextEntry::make('alamat')
                        ->label('Alamat')
                        ->columnSpanFull(),
                ])
                ->columns(2),
            Section::make('Pejabat')
                ->schema([
                    TextEntry::make('nama_lurah')
                        ->label('Nama Lurah')
                        ->placeholder('-'),
                    TextEntry::make('nip_lurah')
                        ->label('NIP Lurah')
                        ->placeholder('-'),
                ])
                ->columns(2),
        ]);
    }
}
