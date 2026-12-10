<?php

namespace App\Filament\Resources\TransaksiKeuangans\Schemas;

use App\Models\Kas;
use App\Models\KategoriKeuangan;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class TransaksiKeuanganForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Transaksi')
                ->schema([
                    Select::make('kas_id')
                        ->label('Akun Kas')
                        ->options(fn () => Kas::query()->pluck('nama', 'id'))
                        ->default(fn () => Kas::query()->first()?->id)
                        ->required(),
                    DatePicker::make('tanggal')
                        ->label('Tanggal Transaksi')
                        ->displayFormat('d-m-Y')
                        ->default(now())
                        ->required(),
                    Select::make('jenis')
                        ->label('Jenis Transaksi')
                        ->options([
                            'masuk' => 'Pemasukan (Masuk)',
                            'keluar' => 'Pengeluaran (Keluar)',
                        ])
                        ->live()
                        ->required(),
                    Select::make('kategori_id')
                        ->label('Kategori')
                        ->options(function (Get $get) {
                            $jenis = $get('jenis');
                            $query = KategoriKeuangan::query();
                            if ($jenis) {
                                $query->where('jenis', $jenis);
                            }

                            return $query->pluck('nama', 'id');
                        })
                        ->searchable()
                        ->required(),
                    TextInput::make('nominal')
                        ->label('Nominal (Rp)')
                        ->placeholder('0')
                        ->numeric()
                        ->prefix('Rp')
                        ->minValue(1)
                        ->required(),
                    Textarea::make('keterangan')
                        ->label('Keterangan')
                        ->placeholder('Keterangan transaksi')
                        ->required()
                        ->rows(3)
                        ->columnSpanFull(),
                ])
                ->columns(2),
            Section::make('Bukti')
                ->schema([
                    FileUpload::make('bukti_path')
                        ->label('Bukti Transaksi (JPG/PNG/PDF)')
                        ->directory('bukti-kas')
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'application/pdf'])
                        ->nullable()
                        ->columnSpanFull(),
                ]),
        ]);
    }
}
