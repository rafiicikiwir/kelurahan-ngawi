<?php

namespace App\Filament\Resources\TransaksiKeuangans\Tables;

use App\Actions\VoidTransaksi;
use App\Models\TransaksiKeuangan;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TransaksiKeuangansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tanggal')
                    ->label('Tanggal')
                    ->date('d-m-Y')
                    ->sortable(),
                TextColumn::make('kas.nama')
                    ->label('Akun Kas')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('jenis')
                    ->label('Jenis')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'masuk' ? 'success' : 'danger')
                    ->sortable(),
                TextColumn::make('kategori.nama')
                    ->label('Kategori')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nominal')
                    ->label('Nominal')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('status')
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
                    })
                    ->sortable(),
                TextColumn::make('keterangan')
                    ->label('Keterangan')
                    ->limit(40)
                    ->searchable(),
                TextColumn::make('dibuatOleh.name')
                    ->label('Dicatat Oleh')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('tanggal', 'desc')
            ->filters([
                SelectFilter::make('jenis')
                    ->options([
                        'masuk' => 'Pemasukan',
                        'keluar' => 'Pengeluaran',
                    ]),
                SelectFilter::make('status')
                    ->options([
                        'valid' => 'Valid',
                        'void' => 'Dibatalkan',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('void')
                    ->label('Batalkan')
                    ->tooltip('Batalkan transaksi ini')
                    ->icon(Heroicon::OutlinedXCircle)
                    ->color('danger')
                    ->modalHeading('Batalkan Transaksi Keuangan')
                    ->modalDescription('Transaksi yang dibatalkan akan otomatis mengembalikan/menyesuaikan saldo kas.')
                    ->modalSubmitActionLabel('Ya, Batalkan')
                    ->visible(fn (TransaksiKeuangan $record): bool => auth()->user()?->can('void', $record) ?? false)
                    ->form([
                        Textarea::make('alasan_void')
                            ->label('Alasan Pembatalan')
                            ->placeholder('Contoh: Salah memasukkan nominal kas')
                            ->required(),
                    ])
                    ->action(function (TransaksiKeuangan $record, array $data): void {
                        app(VoidTransaksi::class)->execute($record, auth()->user(), $data['alasan_void']);

                        Notification::make()
                            ->title('Transaksi berhasil dibatalkan')
                            ->success()
                            ->send();
                    }),
                DeleteAction::make(),
            ])
            ->toolbarActions([]);
    }
}
