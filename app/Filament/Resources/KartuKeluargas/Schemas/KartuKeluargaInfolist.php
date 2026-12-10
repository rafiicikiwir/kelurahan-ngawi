<?php

namespace App\Filament\Resources\KartuKeluargas\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class KartuKeluargaInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Kartu Keluarga')
                    ->schema([
                        TextEntry::make('no_kk')
                            ->label('Nomor KK'),
                        TextEntry::make('status_kk')
                            ->label('Status KK')
                            ->formatStateUsing(fn (string $state): string => $state === 'kelurahan' ? 'KK Kelurahan' : 'KK Luar Kelurahan'),
                        TextEntry::make('rt.nomor')
                            ->label('Wilayah RT / RW')
                            ->formatStateUsing(fn ($record) => $record->rt ? 'RT '.$record->rt->nomor.' / RW '.($record->rt->rw?->nomor ?? '-') : '-')
                            ->placeholder('-'),
                        IconEntry::make('is_active')
                            ->label('Aktif')
                            ->boolean(),
                        TextEntry::make('alamat_tinggal')
                            ->label('Alamat Tinggal')
                            ->columnSpanFull(),
                        TextEntry::make('alamat_asal')
                            ->label('Alamat Asal')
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
                Section::make('Anggota Keluarga Aktif')
                    ->schema([
                        RepeatableEntry::make('anggotaAktif')
                            ->label('')
                            ->schema([
                                TextEntry::make('penduduk.nama')
                                    ->label('Nama'),
                                TextEntry::make('penduduk.nik')
                                    ->label('NIK')
                                    ->placeholder('-'),
                                TextEntry::make('hubungan')
                                    ->label('Hubungan')
                                    ->formatStateUsing(fn (?string $state): string => $state ? ucwords(str_replace('_', ' ', $state)) : '-'),
                                TextEntry::make('tanggal_masuk')
                                    ->label('Tanggal Masuk')
                                    ->date('d-m-Y')
                                    ->placeholder('-'),
                            ])
                            ->columns(4),
                    ]),
            ]);
    }
}
