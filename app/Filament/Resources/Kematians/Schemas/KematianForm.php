<?php

namespace App\Filament\Resources\Kematians\Schemas;

use App\Models\KartuKeluarga;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;

class KematianForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Kematian')
                    ->icon('heroicon-o-x-circle')
                    ->description('Keanggotaan penduduk pada KK akan ditutup dan statusnya diubah menjadi meninggal.')
                    ->schema([
                        Select::make('kartu_keluarga_id')
                            ->label('Kartu Keluarga')
                            ->relationship('kartuKeluarga', 'no_kk')
                            ->searchable()
                            ->preload()
                            ->live()
                            ->required(),
                        Select::make('penduduk_id')
                            ->label('Penduduk yang Meninggal')
                            ->options(function (Get $get) {
                                $kkId = $get('kartu_keluarga_id');
                                if (! $kkId) {
                                    return [];
                                }

                                return KartuKeluarga::query()->find($kkId)
                                    ?->anggotaAktif()
                                    ->with('penduduk')
                                    ->get()
                                    ->pluck('penduduk.nama', 'penduduk_id')
                                    ->all() ?? [];
                            })
                            ->live()
                            ->required()
                            ->searchable()
                            ->unique(
                                table: 'kematians',
                                column: 'penduduk_id',
                                ignoreRecord: true,
                                modifyRuleUsing: fn (Unique $rule): Unique => $rule->whereNull('dibatalkan_pada'),
                            ),
                        DatePicker::make('tanggal_meninggal')
                            ->label('Tanggal Meninggal')
                            ->displayFormat('d-m-Y')
                            ->maxDate(now())
                            ->required(),
                        TextInput::make('tempat_meninggal')
                            ->label('Tempat Meninggal')
                            ->placeholder('Contoh: Ngawi')
                            ->required(),
                        TextInput::make('penyebab')
                            ->label('Penyebab Kematian')
                            ->placeholder('Contoh: Sakit')
                            ->required(),
                        TextInput::make('nomor_akta')
                            ->label('Nomor Akta Kematian (opsional)')
                            ->placeholder('Contoh: 474.3/45/2026'),
                    ])
                    ->columns(2),
                Section::make('Kepala Keluarga Pengganti')
                    ->icon('heroicon-o-user-circle')
                    ->description('Wajib dipilih jika yang meninggal adalah kepala keluarga dan masih ada anggota lain.')
                    ->schema([
                        Select::make('kepala_baru_id')
                            ->label('Kepala Keluarga Pengganti')
                            ->options(function (Get $get) {
                                $kkId = $get('kartu_keluarga_id');
                                $pendudukId = $get('penduduk_id');
                                if (! $kkId || ! $pendudukId) {
                                    return [];
                                }

                                return KartuKeluarga::query()->find($kkId)
                                    ?->anggotaAktif()
                                    ->where('penduduk_id', '!=', $pendudukId)
                                    ->with('penduduk')
                                    ->get()
                                    ->pluck('penduduk.nama', 'penduduk_id')
                                    ->all() ?? [];
                            })
                            ->visible(function (Get $get): bool {
                                $kkId = $get('kartu_keluarga_id');
                                $pendudukId = $get('penduduk_id');
                                if (! $kkId || ! $pendudukId) {
                                    return false;
                                }

                                $kk = KartuKeluarga::query()->find($kkId);
                                if (! $kk) {
                                    return false;
                                }

                                $isKepala = $kk->anggotaAktif()
                                    ->where('penduduk_id', $pendudukId)
                                    ->where('hubungan', 'kepala keluarga')
                                    ->exists();

                                $adaLain = $kk->anggotaAktif()
                                    ->where('penduduk_id', '!=', $pendudukId)
                                    ->exists();

                                return $isKepala && $adaLain;
                            })
                            ->required(function (Get $get): bool {
                                $kkId = $get('kartu_keluarga_id');
                                $pendudukId = $get('penduduk_id');
                                if (! $kkId || ! $pendudukId) {
                                    return false;
                                }

                                $kk = KartuKeluarga::query()->find($kkId);
                                if (! $kk) {
                                    return false;
                                }

                                return $kk->anggotaAktif()->where('penduduk_id', $pendudukId)->where('hubungan', 'kepala keluarga')->exists()
                                    && $kk->anggotaAktif()->where('penduduk_id', '!=', $pendudukId)->exists();
                            })
                            ->searchable()
                            ->columnSpanFull(),
                    ]),
                Section::make('Keterangan')
                    ->schema([
                        Textarea::make('keterangan')
                            ->label('Keterangan (opsional)')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
