<?php

namespace App\Filament\Resources\JenisSurats\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class JenisSuratForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identitas Jenis Surat')
                    ->schema([
                        TextInput::make('kode')
                            ->label('Kode Jenis Surat')
                            ->required()
                            ->maxLength(20)
                            ->unique(ignoreRecord: true)
                            ->helperText('Kode dipakai pada penomoran surat, misalnya DOM, SKTM.'),
                        TextInput::make('nama')
                            ->label('Nama Jenis Surat')
                            ->required()
                            ->maxLength(255),
                        Select::make('level')
                            ->label('Tingkat')
                            ->options([
                                'rt' => 'RT',
                                'rw' => 'RW',
                                'kelurahan' => 'Kelurahan',
                            ])
                            ->required(),
                        Select::make('format_ttd')
                            ->label('Format Tanda Tangan Cetak')
                            ->options([
                                'pejabat_penerbit' => 'Hanya Pejabat Penerbit (1 Tanda Tangan)',
                                'mengetahui_rt' => 'Mengetahui Ketua RT + Pejabat Penerbit (2 Kolom)',
                                'mengetahui_rw' => 'Mengetahui Ketua RW + Lurah (2 Kolom)',
                                'mengetahui_rt_rw' => 'Mengetahui Ketua RT & RW + Lurah (3 Kolom)',
                            ])
                            ->default('pejabat_penerbit')
                            ->required()
                            ->helperText('Pilih pejabat yang membubuhkan tanda tangan pada lembar surat.'),
                        Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true)
                            ->required(),
                    ])
                    ->columns(2),
                Section::make('Template Surat')
                    ->description('Gunakan placeholder data penduduk, contoh: {{nama}}, {{nik}}, {{tempat_lahir}}, {{tanggal_lahir}}, {{jenis_kelamin}}, {{agama}}, {{pekerjaan}}, {{status_perkawinan}}, {{alamat}}, {{keperluan}}.')
                    ->schema([
                        Textarea::make('template')
                            ->label('Isi Template')
                            ->required()
                            ->rows(12)
                            ->columnSpanFull(),
                    ]),
                Section::make('Field Tambahan')
                    ->description('Field tambahan yang diisi petugas saat membuat surat jenis ini.')
                    ->schema([
                        Repeater::make('field_tambahan')
                            ->label('Daftar Field Tambahan')
                            ->schema([
                                TextInput::make('key')
                                    ->label('Kunci')
                                    ->required()
                                    ->maxLength(50),
                                TextInput::make('label')
                                    ->label('Label')
                                    ->required()
                                    ->maxLength(100),
                                Select::make('type')
                                    ->label('Tipe Input')
                                    ->options([
                                        'text' => 'Teks Pendek',
                                        'textarea' => 'Teks Panjang',
                                        'number' => 'Angka',
                                        'date' => 'Tanggal',
                                    ])
                                    ->default('text')
                                    ->required(),
                            ])
                            ->columns(3)
                            ->addActionLabel('Tambah Field')
                            ->reorderable()
                            ->collapsible()
                            ->defaultItems(0)
                            ->dehydrateStateUsing(fn (?array $state): ?array => empty($state) ? null : array_values($state))
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
