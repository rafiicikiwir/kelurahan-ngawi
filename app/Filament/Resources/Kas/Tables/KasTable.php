<?php

namespace App\Filament\Resources\Kas\Tables;

use App\Actions\CloseKasPeriod;
use App\Actions\ReopenKasPeriod;
use App\Actions\VerifyKasPeriod;
use App\Models\Kas;
use App\Models\PeriodeKas;
use App\Services\LaporanKeuanganService;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Validation\ValidationException;

class KasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama')
                    ->label('Nama Kas')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('level')
                    ->label('Tingkat')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'kelurahan' => 'success',
                        'rw' => 'info',
                        'rt' => 'warning',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('saldo_awal')
                    ->label('Saldo Awal')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('saldo_berjalan')
                    ->label('Saldo Berjalan')
                    ->state(fn (Kas $record): string => 'Rp '.number_format($record->hitungSaldo(), 2, ',', '.'))
                    ->sortable(),
                TextColumn::make('status_bulan_ini')
                    ->label('Status Bulan Ini')
                    ->badge()
                    ->state(function (Kas $record): string {
                        $periode = $record->periodes()
                            ->where('tahun', (int) now()->year)
                            ->where('bulan', (int) now()->month)
                            ->first();

                        if (! $periode || ! $periode->ditutup_pada) {
                            return 'Terbuka';
                        }

                        if ($periode->diverifikasi_pada) {
                            return 'Disahkan Lurah';
                        }

                        return 'Tutup Buku';
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'Disahkan Lurah' => 'success',
                        'Tutup Buku' => 'warning',
                        default => 'gray',
                    }),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('tutupBulanIni')
                    ->label('Tutup Buku Bulan Ini')
                    ->icon(Heroicon::OutlinedLockClosed)
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Tutup Buku Kas Bulan Ini')
                    ->modalDescription('Menutup pembukuan bulan berjalan agar transaksi bulan ini dikunci dan saldo akhir tercatat resmi.')
                    ->visible(fn (Kas $record): bool => (auth()->user()?->can('closePeriod', $record) ?? false) && ! $record->isPeriodeDitutup((int) now()->year, (int) now()->month))
                    ->action(function (Kas $record): void {
                        try {
                            app(CloseKasPeriod::class)->execute(
                                $record,
                                auth()->user(),
                                (int) now()->year,
                                (int) now()->month
                            );

                            Notification::make()
                                ->title('Buku kas bulan '.now()->translatedFormat('F Y').' berhasil ditutup')
                                ->success()
                                ->send();
                        } catch (\Throwable $e) {
                            Notification::make()
                                ->title('Gagal menutup buku kas: '.$e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),
                Action::make('verifikasiLurah')
                    ->label('Verifikasi Lurah')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Verifikasi Buku Kas Kelurahan Bulan Ini')
                    ->modalDescription('Mengesahkan laporan penutupan kas kelurahan bulan berjalan.')
                    ->visible(fn (Kas $record): bool => (auth()->user()?->can('verifyPeriod', $record) ?? false)
                        && ! (bool) $record->periodes()->where('tahun', (int) now()->year)->where('bulan', (int) now()->month)->whereNotNull('diverifikasi_pada')->exists()
                    )
                    ->action(function (Kas $record): void {
                        $periode = PeriodeKas::query()
                            ->where('kas_id', $record->id)
                            ->where('tahun', (int) now()->year)
                            ->where('bulan', (int) now()->month)
                            ->first();

                        if (! $periode || $periode->ditutup_pada === null) {
                            Notification::make()
                                ->title('Buku kas bulan ini belum ditutup oleh bendahara/admin')
                                ->danger()
                                ->send();

                            return;
                        }

                        try {
                            app(VerifyKasPeriod::class)->execute(
                                $periode,
                                auth()->user()
                            );

                            Notification::make()
                                ->title('Laporan kas bulan '.now()->translatedFormat('F Y').' berhasil diverifikasi Lurah')
                                ->success()
                                ->send();
                        } catch (ValidationException $e) {
                            Notification::make()
                                ->title($e->validator->errors()->first() ?: 'Gagal memverifikasi laporan kas')
                                ->danger()
                                ->send();
                        } catch (\Throwable $e) {
                            Notification::make()
                                ->title('Gagal memverifikasi: '.$e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),
                Action::make('bukaKembali')
                    ->label('Buka Kunci Buku')
                    ->icon(Heroicon::OutlinedLockOpen)
                    ->color('warning')
                    ->visible(fn (Kas $record): bool => (auth()->user()?->can('reopenPeriod', $record) ?? false) && $record->isPeriodeDitutup((int) now()->year, (int) now()->month))
                    ->form([
                        TextInput::make('alasan')
                            ->label('Alasan Pembukaan Kunci')
                            ->placeholder('Contoh: Koreksi catatan transaksi yang terlewat')
                            ->required(),
                    ])
                    ->action(function (Kas $record, array $data): void {
                        $periode = PeriodeKas::query()
                            ->where('kas_id', $record->id)
                            ->where('tahun', (int) now()->year)
                            ->where('bulan', (int) now()->month)
                            ->first();

                        if (! $periode || $periode->ditutup_pada === null) {
                            Notification::make()
                                ->title('Buku kas bulan ini tidak sedang terkunci')
                                ->danger()
                                ->send();

                            return;
                        }

                        try {
                            app(ReopenKasPeriod::class)->execute(
                                $periode,
                                auth()->user(),
                                $data['alasan']
                            );

                            Notification::make()
                                ->title('Kunci buku kas berhasil dibuka kembali')
                                ->success()
                                ->send();
                        } catch (\Throwable $e) {
                            Notification::make()
                                ->title('Gagal membuka kunci: '.$e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),
                Action::make('eksporLaporan')
                    ->label('Ekspor CSV')
                    ->icon(Heroicon::OutlinedArrowDownTray)
                    ->color('gray')
                    ->visible(fn (Kas $record): bool => auth()->user()?->can('view', $record) ?? false)
                    ->form([
                        Select::make('tahun')
                            ->label('Tahun')
                            ->options([
                                2024 => '2024',
                                2025 => '2025',
                                2026 => '2026',
                                2027 => '2027',
                            ])
                            ->default((int) now()->year)
                            ->required(),
                        Select::make('bulan')
                            ->label('Bulan (Kosongkan untuk tahunan)')
                            ->options([
                                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
                            ])
                            ->nullable(),
                    ])
                    ->action(function (Kas $record, array $data) {
                        abort_unless(auth()->user()?->can('view', $record), 403);

                        return app(LaporanKeuanganService::class)->downloadCsv(
                            $record,
                            (int) $data['tahun'],
                            $data['bulan'] ? (int) $data['bulan'] : null
                        );
                    }),
                Action::make('cetakLaporan')
                    ->label('Cetak / PDF')
                    ->icon(Heroicon::OutlinedPrinter)
                    ->color('gray')
                    ->visible(fn (Kas $record): bool => auth()->user()?->can('view', $record) ?? false)
                    ->url(fn (Kas $record): string => route('kas.laporan.cetak', ['kas' => $record->id, 'tahun' => now()->year, 'bulan' => now()->month]))
                    ->openUrlInNewTab(),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
