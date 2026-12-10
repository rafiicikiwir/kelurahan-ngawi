<?php

namespace App\Filament\Resources\KategoriKeuangans\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class KategoriKeuanganForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Kategori')
                ->schema([
                    Select::make('jenis')
                        ->label('Jenis Kategori')
                        ->options([
                            'masuk' => 'Pemasukan (Masuk)',
                            'keluar' => 'Pengeluaran (Keluar)',
                        ])
                        ->required(),
                    TextInput::make('nama')
                        ->label('Nama Kategori')
                        ->placeholder('Contoh: Iuran Warga')
                        ->required()
                        ->maxLength(255),
                ])
                ->columns(2),
        ]);
    }
}
