<?php

namespace App\Filament\Resources\Surats\Tables;

use App\Actions\CancelSurat;
use App\Actions\DecideSurat;
use App\Actions\ResubmitSurat;
use App\Filament\Resources\Surats\Schemas\SuratInfolist;
use App\Models\Surat;
use App\Support\AksesWilayah;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\ValidationException;

class SuratsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nomor_surat')
                    ->label('Nomor Surat')
                    ->placeholder('Belum terbit')
                    ->searchable(),
                TextColumn::make('jenisSurat.nama')
                    ->label('Jenis Surat')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('level')
                    ->label('Tingkat')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => SuratInfolist::levelLabel($state)),
                TextColumn::make('pemohon.nama')
                    ->label('Pemohon')
                    ->searchable(),
                TextColumn::make('rt.nomor')
                    ->label('RT/RW')
                    ->formatStateUsing(fn ($record) => $record->rt ? $record->rt->nomor.'/'.($record->rt->rw?->nomor ?? '-') : '-')
                    ->placeholder('-'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => SuratInfolist::statusLabel($state))
                    ->color(fn (string $state): string => SuratInfolist::statusColor($state)),
                TextColumn::make('tanggal_terbit')
                    ->label('Tanggal Terbit')
                    ->date('d-m-Y')
                    ->sortable()
                    ->placeholder('-'),
                TextColumn::make('created_at')
                    ->label('Diajukan')
                    ->dateTime('d-m-Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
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
                    ]),
                SelectFilter::make('jenis_surat_id')
                    ->label('Jenis Surat')
                    ->relationship('jenisSurat', 'nama')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('level')
                    ->label('Tingkat')
                    ->options([
                        'rt' => 'RT',
                        'rw' => 'RW',
                        'kelurahan' => 'Kelurahan',
                    ]),
                Filter::make('periode')
                    ->label('Periode Pengajuan')
                    ->form([
                        DatePicker::make('dari')->label('Dari Tanggal'),
                        DatePicker::make('sampai')->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['dari'] ?? null, fn (Builder $q, $date): Builder => $q->whereDate('created_at', '>=', $date))
                            ->when($data['sampai'] ?? null, fn (Builder $q, $date): Builder => $q->whereDate('created_at', '<=', $date));
                    }),
            ])
            ->recordActions([
                ViewAction::make(),
                self::setujuiAction(),
                self::tolakAction(),
                self::ajukanUlangAction(),
                self::batalkanAction(),
                self::pdfAction(),
                EditAction::make()
                    ->visible(fn (Surat $record): bool => in_array($record->status, ['draft', 'ditolak_rt', 'ditolak_rw', 'ditolak_verifikasi', 'ditolak_lurah'], true)),
                DeleteAction::make()
                    ->visible(fn (Surat $record): bool => (bool) auth()->user()?->can('delete', $record)),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    /**
     * Tahap persetujuan yang sedang menunggu untuk sebuah surat.
     */
    public static function tahapMenunggu(Surat $surat): ?string
    {
        return match ($surat->status) {
            'menunggu_rt' => 'rt',
            'menunggu_rw' => 'rw',
            'menunggu_verifikasi' => 'verifikasi_admin',
            'menunggu_lurah' => 'lurah',
            default => null,
        };
    }

    /**
     * Apakah pengguna saat ini berwenang menyetujui tahap yang menunggu.
     */
    public static function bolehSetujui(Surat $surat): bool
    {
        return DecideSurat::bolehPutuskan(auth()->user(), $surat);
    }

    private static function setujuiAction(): Action
    {
        return Action::make('setujui')
            ->label('Setujui')
            ->icon('heroicon-o-check-circle')
            ->color('success')
            ->requiresConfirmation()
            ->modalHeading('Setujui Surat')
            ->form([
                Textarea::make('catatan')
                    ->label('Catatan (opsional)')
                    ->rows(2),
            ])
            ->visible(fn (Surat $record): bool => self::bolehSetujui($record))
            ->action(function (Surat $record, array $data): void {
                try {
                    app(DecideSurat::class)->execute($record, 'setuju', $data['catatan'] ?? null);
                    Notification::make()->title('Surat berhasil disetujui.')->success()->send();
                } catch (ValidationException $exception) {
                    Notification::make()
                        ->title('Gagal menyetujui surat.')
                        ->body(collect($exception->errors())->flatten()->first())
                        ->danger()
                        ->send();
                }
            });
    }

    private static function tolakAction(): Action
    {
        return Action::make('tolak')
            ->label('Tolak')
            ->icon('heroicon-o-x-circle')
            ->color('danger')
            ->modalHeading('Tolak Surat')
            ->form([
                Textarea::make('catatan')
                    ->label('Alasan Penolakan')
                    ->required()
                    ->rows(2),
            ])
            ->visible(fn (Surat $record): bool => self::bolehSetujui($record))
            ->action(function (Surat $record, array $data): void {
                try {
                    app(DecideSurat::class)->execute($record, 'tolak', $data['catatan']);
                    Notification::make()->title('Surat ditolak.')->warning()->send();
                } catch (ValidationException $exception) {
                    Notification::make()
                        ->title('Gagal menolak surat.')
                        ->body(collect($exception->errors())->flatten()->first())
                        ->danger()
                        ->send();
                }
            });
    }

    private static function ajukanUlangAction(): Action
    {
        return Action::make('ajukanUlang')
            ->label('Ajukan Ulang')
            ->icon('heroicon-o-arrow-path')
            ->color('warning')
            ->requiresConfirmation()
            ->modalHeading('Ajukan Ulang Surat')
            ->visible(fn (Surat $record): bool => in_array($record->status, ['ditolak_rt', 'ditolak_rw', 'ditolak_verifikasi', 'ditolak_lurah'], true)
                && (auth()->user()?->can('Update:Surat') ?? false)
                && AksesWilayah::dapatAksesRt(auth()->user(), $record->rt_id))
            ->action(function (Surat $record): void {
                try {
                    app(ResubmitSurat::class)->execute($record);
                    Notification::make()->title('Surat diajukan ulang.')->success()->send();
                } catch (ValidationException $exception) {
                    Notification::make()
                        ->title('Gagal mengajukan ulang surat.')
                        ->body(collect($exception->errors())->flatten()->first())
                        ->danger()
                        ->send();
                }
            });
    }

    private static function batalkanAction(): Action
    {
        return Action::make('batalkan')
            ->label('Batalkan')
            ->icon('heroicon-o-no-symbol')
            ->color('danger')
            ->modalHeading('Batalkan Surat')
            ->form([
                Textarea::make('alasan')
                    ->label('Alasan Pembatalan')
                    ->required()
                    ->rows(2),
            ])
            ->visible(fn (Surat $record): bool => $record->status === 'terbit' && (auth()->user()?->can('surat.batalkan') ?? false))
            ->action(function (Surat $record, array $data): void {
                try {
                    app(CancelSurat::class)->execute($record, $data['alasan']);
                    Notification::make()->title('Surat dibatalkan.')->warning()->send();
                } catch (ValidationException $exception) {
                    Notification::make()
                        ->title('Gagal membatalkan surat.')
                        ->body(collect($exception->errors())->flatten()->first())
                        ->danger()
                        ->send();
                }
            });
    }

    private static function pdfAction(): Action
    {
        return Action::make('pdf')
            ->label('Cetak PDF')
            ->icon('heroicon-o-printer')
            ->url(fn (Surat $record): string => route('surat.pdf', $record))
            ->openUrlInNewTab()
            ->visible(fn (Surat $record): bool => $record->status === 'terbit' && (auth()->user()?->can('view', $record) ?? false));
    }
}
