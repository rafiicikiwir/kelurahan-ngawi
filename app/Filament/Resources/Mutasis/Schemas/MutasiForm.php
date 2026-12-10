<?php

namespace App\Filament\Resources\Mutasis\Schemas;

use App\Models\KartuKeluarga;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class MutasiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Mutasi')
                    ->icon('heroicon-o-arrow-path')
                    ->description('Catat perpindahan penduduk masuk atau keluar dari wilayah.')
                    ->schema([
                        Select::make('jenis')
                            ->label('Jenis Mutasi')
                            ->options([
                                'pindah_datang' => 'Pindah Datang (dari luar kelurahan)',
                                'pindah_rt' => 'Pindah RT (tetap di kelurahan)',
                                'pindah_keluar' => 'Pindah Keluar (ke luar kelurahan)',
                            ])
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set, Get $get) {
                                $kkId = $get('kartu_keluarga_id');
                                if (! $kkId) {
                                    return;
                                }

                                $kk = KartuKeluarga::query()->find($kkId);
                                if (! $kk) {
                                    return;
                                }

                                if ($state === 'pindah_keluar') {
                                    $set('alamat_lama', $kk->alamat_tinggal);
                                    $set('alamat_baru', null);
                                } elseif ($state === 'pindah_datang') {
                                    $set('alamat_lama', $kk->alamat_asal ?? null);
                                    $set('alamat_baru', $kk->alamat_tinggal);
                                }
                            })
                            ->required(),
                        Select::make('kartu_keluarga_id')
                            ->label('KK Asal')
                            ->helperText('Pindah datang hanya memakai KK luar kelurahan. KK kelurahan tidak muncul di sini.')
                            ->relationship('kartuKeluarga', 'no_kk', modifyQueryUsing: function ($query, Get $get) {
                                if ($get('jenis') === 'pindah_datang') {
                                    $query->where('status_kk', 'luar kelurahan');
                                }
                            })
                            ->searchable()
                            ->preload()
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set, Get $get) {
                                if (! $state) {
                                    return;
                                }

                                $kk = KartuKeluarga::query()->find($state);
                                if (! $kk) {
                                    return;
                                }

                                if ($get('jenis') === 'pindah_keluar') {
                                    $set('alamat_lama', $kk->alamat_tinggal);
                                } elseif ($get('jenis') === 'pindah_datang') {
                                    if (filled($kk->alamat_asal)) {
                                        $set('alamat_lama', $kk->alamat_asal);
                                    }
                                    if (blank($get('alamat_baru'))) {
                                        $set('alamat_baru', $kk->alamat_tinggal);
                                    }
                                }
                            })
                            ->required(),
                        Select::make('kartu_keluarga_tujuan_id')
                            ->label('KK Tujuan')
                            ->relationship('kartuKeluarga', 'no_kk')
                            ->options(fn (Get $get) => KartuKeluarga::query()
                                ->where('is_active', true)
                                ->whereKeyNot($get('kartu_keluarga_id'))
                                ->pluck('no_kk', 'id'))
                            ->searchable()
                            ->visible(fn (Get $get): bool => $get('jenis') === 'pindah_rt')
                            ->required(fn (Get $get): bool => $get('jenis') === 'pindah_rt'),
                        Select::make('penduduk_ids')
                            ->label('Anggota yang Dimutasi')
                            ->multiple()
                            ->options(function (Get $get) {
                                $kkId = $get('kartu_keluarga_id');
                                if (! $kkId) {
                                    return [];
                                }

                                $query = KartuKeluarga::query()->find($kkId)?->anggotaAktif()->with('penduduk');
                                if (! $query) {
                                    return [];
                                }

                                if ($get('jenis') === 'pindah_keluar') {
                                    $query = $query->whereHas('penduduk', fn ($q) => $q->where('is_active', true));
                                }

                                return $query->get()->pluck('penduduk.nama', 'penduduk_id')->all();
                            })
                            ->live()
                            ->required()
                            ->searchable(),
                        DatePicker::make('tanggal_mutasi')
                            ->label('Tanggal Mutasi')
                            ->displayFormat('d-m-Y')
                            ->maxDate(now())
                            ->required(),
                        TextInput::make('alasan')
                            ->label('Alasan (opsional)')
                            ->placeholder('Contoh: Pekerjaan'),
                        TextInput::make('nomor_surat_pindah')
                            ->label('Nomor Surat Pindah (opsional)')
                            ->placeholder('Contoh: 474.2/78/2026'),
                    ])
                    ->columns(2),
                Section::make('Alamat')
                    ->icon('heroicon-o-map')
                    ->schema([
                        Textarea::make('alamat_lama')
                            ->label('Alamat Lama')
                            ->placeholder('Isi alamat lama / asal')
                            ->required()
                            ->disabled(fn (Get $get): bool => $get('jenis') === 'pindah_keluar')
                            ->rows(2),
                        Textarea::make('alamat_baru')
                            ->label('Alamat Tujuan')
                            ->placeholder('Isi alamat tujuan')
                            ->rows(2)
                            ->disabled(fn (Get $get): bool => $get('jenis') === 'pindah_datang')
                            ->required(fn (Get $get): bool => $get('jenis') === 'pindah_keluar'),
                    ])
                    ->columns(2),
                Section::make('Kepala Keluarga Pengganti')
                    ->icon('heroicon-o-user-circle')
                    ->description('Wajib diisi jika kepala keluarga ikut pindah keluar.')
                    ->schema([
                        Select::make('kepala_baru_id')
                            ->label('Kepala Keluarga Pengganti')
                            ->options(function (Get $get) {
                                $kkId = $get('kartu_keluarga_id');
                                $jenis = $get('jenis');
                                $pendudukIds = $get('penduduk_ids') ?? [];
                                if (! $kkId || $jenis !== 'pindah_keluar' || empty($pendudukIds)) {
                                    return [];
                                }

                                $kk = KartuKeluarga::query()->find($kkId);
                                if (! $kk) {
                                    return [];
                                }

                                $kepalaId = $kk->anggotaAktif()->where('hubungan', 'kepala keluarga')->value('penduduk_id');
                                if (! $kepalaId || ! in_array($kepalaId, $pendudukIds)) {
                                    return [];
                                }

                                return $kk->anggotaAktif()
                                    ->whereNotIn('penduduk_id', $pendudukIds)
                                    ->with('penduduk')
                                    ->get()
                                    ->pluck('penduduk.nama', 'penduduk_id')
                                    ->all();
                            })
                            ->searchable()
                            ->columnSpanFull(),
                    ])
                    ->visible(function (Get $get): bool {
                        if ($get('jenis') !== 'pindah_keluar') {
                            return false;
                        }

                        $kkId = $get('kartu_keluarga_id');
                        $pendudukIds = $get('penduduk_ids') ?? [];
                        if (! $kkId || empty($pendudukIds)) {
                            return false;
                        }

                        $kk = KartuKeluarga::query()->find($kkId);
                        if (! $kk) {
                            return false;
                        }

                        $kepalaId = $kk->anggotaAktif()->where('hubungan', 'kepala keluarga')->value('penduduk_id');

                        return $kepalaId && in_array($kepalaId, $pendudukIds);
                    }),
            ]);
    }
}
