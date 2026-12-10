<?php

namespace App\Filament\Resources\Kelahirans\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class KelahiranInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Kelahiran')
                    ->schema([
                        TextEntry::make('kartuKeluarga.no_kk')
                            ->label('Kartu Keluarga'),
                        TextEntry::make('penduduk.nama')
                            ->label('Penduduk')
                            ->placeholder('-'),
                        TextEntry::make('ayah.nama')
                            ->label('Ayah')
                            ->placeholder('-'),
                        TextEntry::make('ibu.nama')
                            ->label('Ibu')
                            ->placeholder('-'),
                        TextEntry::make('anak_ke')
                            ->label('Anak Ke-')
                            ->numeric(),
                        TextEntry::make('nomor_akta')
                            ->label('Nomor Akta')
                            ->placeholder('-'),
                    ])
                    ->columns(2),
                Section::make('Pencatatan')
                    ->schema([
                        TextEntry::make('dicatatOleh.name')
                            ->label('Dicatat Oleh')
                            ->icon('heroicon-o-user')
                            ->placeholder('-'),
                        TextEntry::make('dibatalkan_pada')
                            ->label('Dibatalkan Pada')
                            ->dateTime('d-m-Y H:i')
                            ->placeholder('-'),
                        TextEntry::make('alasan_batal')
                            ->label('Alasan Batal')
                            ->placeholder('-')
                            ->columnSpanFull(),
                        TextEntry::make('created_at')
                            ->label('Dibuat')
                            ->dateTime('d-m-Y H:i')
                            ->placeholder('-'),
                        TextEntry::make('updated_at')
                            ->label('Diubah')
                            ->dateTime('d-m-Y H:i')
                            ->placeholder('-'),
                    ])
                    ->columns(2),
            ]);
    }
}
