<?php

namespace App\Filament\Resources\Kas\Schemas;

use App\Models\Kas;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class KasInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Buku Kas')
                ->icon('heroicon-o-banknotes')
                ->description('Rincian data dan saldo buku kas.')
                ->schema([
                    TextEntry::make('nama')
                        ->label('Nama Akun Kas')
                        ->icon('heroicon-o-wallet'),
                    TextEntry::make('level')
                        ->label('Tingkat')
                        ->badge()
                        ->color(fn (string $state): string => match ($state) {
                            'kelurahan' => 'success',
                            'rw' => 'info',
                            'rt' => 'warning',
                            default => 'gray',
                        }),
                    TextEntry::make('wilayah')
                        ->label('Wilayah Naungan')
                        ->state(function (Kas $record): string {
                            if ($record->level === 'kelurahan') {
                                return 'Seluruh Kelurahan Ngawi';
                            }
                            if ($record->level === 'rw') {
                                return 'RW '.($record->rw?->nomor ?? '-');
                            }
                            if ($record->level === 'rt') {
                                return 'RT '.($record->rt?->nomor ?? '-').' / RW '.($record->rt?->rw?->nomor ?? '-');
                            }

                            return '-';
                        })
                        ->icon('heroicon-o-map-pin'),
                    TextEntry::make('saldo_awal')
                        ->label('Saldo Awal')
                        ->money('IDR'),
                    TextEntry::make('saldo_berjalan')
                        ->label('Saldo Berjalan')
                        ->weight('bold')
                        ->state(fn (Kas $record): string => 'Rp '.number_format($record->hitungSaldo(), 2, ',', '.')),
                ])
                ->columns(2),
        ]);
    }
}
