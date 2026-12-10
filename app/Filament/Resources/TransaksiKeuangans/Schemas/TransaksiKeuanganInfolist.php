<?php

namespace App\Filament\Resources\TransaksiKeuangans\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TransaksiKeuanganInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Rincian Transaksi Keuangan')
                ->icon('heroicon-o-banknotes')
                ->description('Informasi lengkap catatan transaksi kas.')
                ->schema([
                    TextEntry::make('kas.nama')
                        ->label('Akun Kas')
                        ->icon('heroicon-o-wallet'),
                    TextEntry::make('tanggal')
                        ->label('Tanggal Transaksi')
                        ->icon('heroicon-o-calendar')
                        ->date('d-m-Y'),
                    TextEntry::make('jenis')
                        ->label('Jenis Transaksi')
                        ->badge()
                        ->formatStateUsing(fn (string $state): string => match ($state) {
                            'masuk' => 'Pemasukan (Masuk)',
                            'keluar' => 'Pengeluaran (Keluar)',
                            default => ucfirst($state),
                        })
                        ->color(fn (string $state): string => $state === 'masuk' ? 'success' : 'danger'),
                    TextEntry::make('kategori.nama')
                        ->label('Kategori')
                        ->icon('heroicon-o-tag')
                        ->placeholder('-'),
                    TextEntry::make('nominal')
                        ->label('Nominal Transaksi')
                        ->money('IDR')
                        ->weight('bold')
                        ->color(fn ($record): string => $record->jenis === 'masuk' ? 'success' : 'danger'),
                    TextEntry::make('status')
                        ->label('Status')
                        ->badge()
                        ->formatStateUsing(fn (string $state): string => match ($state) {
                            'valid' => 'Valid',
                            'void' => 'Dibatalkan',
                            default => ucfirst($state),
                        })
                        ->color(fn (string $state): string => match ($state) {
                            'valid' => 'success',
                            'void' => 'danger',
                            default => 'gray',
                        }),
                    TextEntry::make('dibuatOleh.name')
                        ->label('Dicatat Oleh')
                        ->icon('heroicon-o-user')
                        ->placeholder('-'),
                    TextEntry::make('created_at')
                        ->label('Waktu Pencatatan')
                        ->icon('heroicon-o-clock')
                        ->dateTime('d-m-Y H:i'),
                    TextEntry::make('alasan_void')
                        ->label('Alasan Pembatalan')
                        ->columnSpanFull()
                        ->color('danger')
                        ->visible(fn ($record): bool => $record->status === 'void'),
                    TextEntry::make('keterangan')
                        ->label('Keterangan')
                        ->columnSpanFull()
                        ->placeholder('-'),
                ])
                ->columns(2),

            Section::make('Bukti Transaksi')
                ->icon('heroicon-o-paper-clip')
                ->description('Lampiran nota, kuitansi, atau dokumen pendukung.')
                ->schema([
                    ImageEntry::make('bukti_path')
                        ->label('')
                        ->disk('public')
                        ->visibility('public')
                        ->columnSpanFull(),
                ])
                ->collapsible()
                ->visible(fn ($record): bool => ! empty($record->bukti_path)),
        ]);
    }
}
