<?php

namespace App\Filament\Resources\Penduduks\Schemas;

use App\Filament\Resources\Penduduks\Tables\PenduduksTable;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PendudukInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identitas Penduduk')
                    ->schema([
                        TextEntry::make('nik')
                            ->label('NIK')
                            ->formatStateUsing(fn (?string $state): string => PenduduksTable::nik($state))
                            ->placeholder('-'),
                        TextEntry::make('nik_status')
                            ->label('Status NIK')
                            ->badge(),
                        TextEntry::make('nama')
                            ->label('Nama Lengkap'),
                        TextEntry::make('jenis_kelamin')
                            ->label('Jenis Kelamin')
                            ->formatStateUsing(fn (string $state): string => $state === 'L' ? 'Laki-laki' : 'Perempuan'),
                        TextEntry::make('tempat_lahir')
                            ->label('Tempat Lahir'),
                        TextEntry::make('tanggal_lahir')
                            ->label('Tanggal Lahir')
                            ->date('d-m-Y'),
                        TextEntry::make('agama.nama')
                            ->label('Agama')
                            ->placeholder('-'),
                        TextEntry::make('status_perkawinan')
                            ->label('Status Perkawinan')
                            ->formatStateUsing(fn (?string $state): string => $state ? ucwords(str_replace('_', ' ', $state)) : '-'),
                        TextEntry::make('pendidikan.nama')
                            ->label('Pendidikan')
                            ->placeholder('-'),
                        TextEntry::make('pekerjaan.nama')
                            ->label('Pekerjaan')
                            ->placeholder('-'),
                        TextEntry::make('golongan_darah')
                            ->label('Golongan Darah')
                            ->placeholder('-'),
                        TextEntry::make('no_hp')
                            ->label('Nomor HP')
                            ->placeholder('-'),
                        TextEntry::make('email')
                            ->label('Email')
                            ->placeholder('-'),
                    ])
                    ->columns(2),
                Section::make('Data Wilayah dan Sistem')
                    ->schema([
                        TextEntry::make('rt.nomor')
                            ->label('Wilayah RT / RW')
                            ->formatStateUsing(fn ($record) => $record->rt ? 'RT '.$record->rt->nomor.' / RW '.($record->rt->rw?->nomor ?? '-') : '-')
                            ->placeholder('-'),
                        TextEntry::make('anggotaAktif.kartuKeluarga.no_kk')
                            ->label('Nomor KK')
                            ->placeholder('Belum terdaftar di KK'),
                        TextEntry::make('anggotaAktif.hubungan')
                            ->label('Hubungan dalam KK')
                            ->formatStateUsing(fn (?string $state): string => $state ? ucwords(str_replace('_', ' ', $state)) : '-')
                            ->placeholder('-'),
                        TextEntry::make('status_domisili')
                            ->label('Status Domisili')
                            ->formatStateUsing(fn (?string $state): string => $state ? ucwords(str_replace('_', ' ', $state)) : '-'),
                        TextEntry::make('tanggal_masuk')
                            ->label('Tanggal Masuk')
                            ->date('d-m-Y')
                            ->placeholder('-'),
                        IconEntry::make('is_active')
                            ->label('Aktif')
                            ->boolean(),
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
