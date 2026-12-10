<?php

namespace App\Filament\Resources\Surats\Schemas;

use App\Models\Surat;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SuratInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Surat')
                    ->schema([
                        TextEntry::make('jenisSurat.nama')
                            ->label('Jenis Surat'),
                        TextEntry::make('level')
                            ->label('Tingkat')
                            ->formatStateUsing(fn (string $state): string => self::levelLabel($state)),
                        TextEntry::make('pemohon.nama')
                            ->label('Pemohon'),
                        TextEntry::make('rt.nomor')
                            ->label('Wilayah RT / RW')
                            ->formatStateUsing(fn ($record) => $record->rt ? 'RT '.$record->rt->nomor.' / RW '.($record->rt->rw?->nomor ?? '-') : '-')
                            ->placeholder('-'),
                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->formatStateUsing(fn (string $state): string => self::statusLabel($state))
                            ->color(fn (string $state): string => self::statusColor($state)),
                        TextEntry::make('nomor_surat')
                            ->label('Nomor Surat')
                            ->placeholder('-'),
                        TextEntry::make('tanggal_terbit')
                            ->label('Tanggal Terbit')
                            ->date('d-m-Y')
                            ->placeholder('-'),
                        TextEntry::make('dibuatOleh.name')
                            ->label('Dibuat Oleh')
                            ->placeholder('-'),
                        TextEntry::make('keperluan')
                            ->label('Keperluan')
                            ->columnSpanFull(),
                        TextEntry::make('alasan_tolak')
                            ->label('Alasan Penolakan')
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
                Section::make('Data Tambahan')
                    ->icon('heroicon-o-clipboard-document-list')
                    ->visible(fn (Surat $record): bool => ! empty($record->data_tambahan))
                    ->schema(fn (Surat $record): array => self::dataTambahanEntries($record))
                    ->columns(2),
                Section::make('Riwayat Persetujuan')
                    ->schema([
                        RepeatableEntry::make('persetujuans')
                            ->label('')
                            ->schema([
                                TextEntry::make('tahap')
                                    ->label('Tahap')
                                    ->formatStateUsing(fn (string $state): string => self::tahapLabel($state)),
                                TextEntry::make('user.name')
                                    ->label('Petugas'),
                                TextEntry::make('keputusan')
                                    ->label('Keputusan')
                                    ->badge()
                                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                                    ->color(fn (string $state): string => $state === 'setuju' ? 'success' : 'danger'),
                                TextEntry::make('catatan')
                                    ->label('Catatan')
                                    ->placeholder('-'),
                                TextEntry::make('diputuskan_pada')
                                    ->label('Waktu')
                                    ->dateTime('d-m-Y H:i'),
                            ])
                            ->columns(5),
                    ])
                    ->visible(fn (Surat $record): bool => $record->persetujuans()->exists()),
            ]);
    }

    /**
     * @return array<TextEntry>
     */
    private static function dataTambahanEntries(Surat $record): array
    {
        $data = $record->data_tambahan ?? [];

        return collect($record->jenisSurat?->field_tambahan ?? [])
            ->map(function ($field) use ($data) {
                $key = is_array($field) ? ($field['key'] ?? null) : $field;

                if (! $key) {
                    return null;
                }

                $label = is_array($field) ? ($field['label'] ?? $key) : $key;

                return TextEntry::make('data_tambahan.'.$key)
                    ->label($label)
                    ->state($data[$key] ?? '-')
                    ->placeholder('-');
            })
            ->filter()
            ->values()
            ->all();
    }

    public static function levelLabel(string $level): string
    {
        return match ($level) {
            'rt' => 'RT',
            'rw' => 'RW',
            'kelurahan' => 'Kelurahan',
            default => $level,
        };
    }

    public static function tahapLabel(string $tahap): string
    {
        return match ($tahap) {
            'rt' => 'Persetujuan RT',
            'rw' => 'Persetujuan RW',
            'verifikasi_admin' => 'Verifikasi Admin',
            'lurah' => 'Tanda Tangan Lurah',
            default => $tahap,
        };
    }

    public static function statusLabel(string $status): string
    {
        return match ($status) {
            'draft' => 'Draft',
            'menunggu_rt' => 'Menunggu RT',
            'ditolak_rt' => 'Ditolak RT',
            'menunggu_rw' => 'Menunggu RW',
            'ditolak_rw' => 'Ditolak RW',
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'ditolak_verifikasi' => 'Ditolak Verifikasi',
            'menunggu_lurah' => 'Menunggu Lurah',
            'ditolak_lurah' => 'Ditolak Lurah',
            'terbit' => 'Terbit',
            'dibatalkan' => 'Dibatalkan',
            default => $status,
        };
    }

    public static function statusColor(string $status): string
    {
        return match (true) {
            $status === 'terbit' => 'success',
            $status === 'dibatalkan' => 'gray',
            str_starts_with($status, 'ditolak') => 'danger',
            default => 'warning',
        };
    }
}
