<?php

namespace App\Filament\Resources\Kelahirans\Schemas;

use App\Models\KartuKeluarga;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class KelahiranForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Kelahiran')
                    ->icon('heroicon-o-cake')
                    ->description('Bayi akan otomatis ditambahkan sebagai anggota keluarga pada KK yang dipilih.')
                    ->schema([
                        Select::make('kartu_keluarga_id')
                            ->label('Kartu Keluarga')
                            ->relationship('kartuKeluarga', 'no_kk')
                            ->searchable()
                            ->preload()
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set) {
                                if (! $state) {
                                    return;
                                }

                                $kk = KartuKeluarga::query()->with('anggotaAktif.penduduk')->find($state);
                                if (! $kk) {
                                    return;
                                }

                                // Auto-fill ayah jika ada kepala keluarga/suami laki-laki
                                $ayah = $kk->anggotaAktif->first(fn ($a) => in_array($a->hubungan, ['kepala keluarga', 'suami'], true) && $a->penduduk?->jenis_kelamin === 'L');
                                if ($ayah) {
                                    $set('ayah_id', $ayah->penduduk_id);
                                }

                                // Auto-fill ibu jika ada istri/kepala keluarga perempuan
                                $ibu = $kk->anggotaAktif->first(fn ($a) => in_array($a->hubungan, ['istri', 'kepala keluarga'], true) && $a->penduduk?->jenis_kelamin === 'P');
                                if ($ibu) {
                                    $set('ibu_id', $ibu->penduduk_id);
                                }
                            })
                            ->required(),
                        TextInput::make('anak_ke')
                            ->label('Anak Ke-')
                            ->required()
                            ->numeric()
                            ->minValue(1),
                        TextInput::make('nama')
                            ->label('Nama Bayi')
                            ->placeholder('Contoh: Ahmad Fauzi')
                            ->required()
                            ->visibleOn('create'),
                        Select::make('jenis_kelamin')
                            ->label('Jenis Kelamin')
                            ->options([
                                'L' => 'Laki-laki',
                                'P' => 'Perempuan',
                            ])
                            ->required()
                            ->visibleOn('create'),
                        TextInput::make('tempat_lahir')
                            ->label('Tempat Lahir')
                            ->placeholder('Contoh: Ngawi')
                            ->required()
                            ->visibleOn('create'),
                        DatePicker::make('tanggal_lahir')
                            ->label('Tanggal Lahir')
                            ->displayFormat('d-m-Y')
                            ->maxDate(now())
                            ->required()
                            ->visibleOn('create'),
                    ])
                    ->columns(2),
                Section::make('Data Orang Tua & Akta')
                    ->icon('heroicon-o-users')
                    ->schema([
                        Select::make('ayah_id')
                            ->label('Ayah (opsional)')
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
                            ->searchable(),
                        Select::make('ibu_id')
                            ->label('Ibu (opsional)')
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
                            ->searchable(),
                        TextInput::make('nik')
                            ->label('NIK Bayi (opsional)')
                            ->validationAttribute('NIK Bayi')
                            ->helperText('Isi setelah NIK terbit. Boleh dikosongkan.')
                            ->tel()
                            ->inputMode('numeric')
                            ->mask('9999999999999999')
                            ->minLength(16)
                            ->maxLength(16)
                            ->rule('digits:16')
                            ->unique(table: 'penduduks', column: 'nik', ignoreRecord: true)
                            ->visibleOn('create'),
                        TextInput::make('nomor_akta')
                            ->label('Nomor Akta Kelahiran (opsional)')
                            ->placeholder('Contoh: 474.1/123/2026'),
                    ])
                    ->columns(2),
            ]);
    }
}
