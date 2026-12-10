<?php

namespace App\Filament\Resources\Mutasis\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MutasiInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Mutasi')
                    ->schema([
                        TextEntry::make('jenis')
                            ->label('Jenis Mutasi'),
                        TextEntry::make('kartuKeluarga.no_kk')
                            ->label('Kartu Keluarga'),
                        TextEntry::make('tanggal_mutasi')
                            ->label('Tanggal Mutasi')
                            ->date('d-m-Y'),
                        TextEntry::make('nomor_surat_pindah')
                            ->label('Nomor Surat Pindah')
                            ->placeholder('-'),
                        TextEntry::make('alamat_lama')
                            ->label('Alamat Lama')
                            ->columnSpanFull(),
                        TextEntry::make('alamat_baru')
                            ->label('Alamat Baru')
                            ->columnSpanFull(),
                        TextEntry::make('alasan')
                            ->label('Alasan')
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
