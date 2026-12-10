<?php

namespace App\Filament\Resources\Kematians\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class KematianInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Kematian')
                    ->schema([
                        TextEntry::make('penduduk.nama')
                            ->label('Penduduk')
                            ->placeholder('-'),
                        TextEntry::make('kartuKeluarga.no_kk')
                            ->label('Kartu Keluarga'),
                        TextEntry::make('tanggal_meninggal')
                            ->label('Tanggal Meninggal')
                            ->date('d-m-Y'),
                        TextEntry::make('tempat_meninggal')
                            ->label('Tempat Meninggal'),
                        TextEntry::make('penyebab')
                            ->label('Penyebab'),
                        TextEntry::make('nomor_akta')
                            ->label('Nomor Akta')
                            ->placeholder('-'),
                        TextEntry::make('keterangan')
                            ->label('Keterangan')
                            ->placeholder('-')
                            ->columnSpanFull(),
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
