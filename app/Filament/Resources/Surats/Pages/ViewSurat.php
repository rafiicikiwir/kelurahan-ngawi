<?php

namespace App\Filament\Resources\Surats\Pages;

use App\Actions\CancelSurat;
use App\Actions\DecideSurat;
use App\Actions\ResubmitSurat;
use App\Filament\Resources\Surats\SuratResource;
use App\Filament\Resources\Surats\Tables\SuratsTable;
use App\Support\AksesWilayah;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Validation\ValidationException;

class ViewSurat extends ViewRecord
{
    protected static string $resource = SuratResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('setujui')
                ->label('Setujui')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->requiresConfirmation()
                ->visible(fn (): bool => SuratsTable::bolehSetujui($this->record))
                ->action(function (): void {
                    $this->jalankan(fn () => app(DecideSurat::class)->execute($this->record, 'setuju'), 'Surat berhasil disetujui.');
                }),
            Action::make('tolak')
                ->label('Tolak')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->form([
                    Textarea::make('catatan')->label('Alasan Penolakan')->required()->rows(2),
                ])
                ->visible(fn (): bool => SuratsTable::bolehSetujui($this->record))
                ->action(function (array $data): void {
                    $this->jalankan(fn () => app(DecideSurat::class)->execute($this->record, 'tolak', $data['catatan']), 'Surat ditolak.');
                }),
            Action::make('ajukanUlang')
                ->label('Ajukan Ulang')
                ->icon('heroicon-o-arrow-path')
                ->color('warning')
                ->requiresConfirmation()
                ->visible(fn (): bool => in_array($this->record->status, ['ditolak_rt', 'ditolak_rw', 'ditolak_verifikasi', 'ditolak_lurah'], true)
                    && (auth()->user()?->can('Update:Surat') ?? false)
                    && AksesWilayah::dapatAksesRt(auth()->user(), $this->record->rt_id))
                ->action(function (): void {
                    $this->jalankan(fn () => app(ResubmitSurat::class)->execute($this->record), 'Surat diajukan ulang.');
                }),
            Action::make('batalkan')
                ->label('Batalkan')
                ->icon('heroicon-o-no-symbol')
                ->color('danger')
                ->form([
                    Textarea::make('alasan')->label('Alasan Pembatalan')->required()->rows(2),
                ])
                ->visible(fn (): bool => $this->record->status === 'terbit' && (auth()->user()?->can('surat.batalkan') ?? false))
                ->action(function (array $data): void {
                    $this->jalankan(fn () => app(CancelSurat::class)->execute($this->record, $data['alasan']), 'Surat dibatalkan.');
                }),
            Action::make('pdf')
                ->label('Cetak PDF')
                ->icon('heroicon-o-printer')
                ->url(fn (): string => route('surat.pdf', $this->record))
                ->openUrlInNewTab()
                ->visible(fn (): bool => $this->record->status === 'terbit' && (auth()->user()?->can('view', $this->record) ?? false)),
            EditAction::make()
                ->visible(fn (): bool => in_array($this->record->status, ['draft', 'ditolak_rt', 'ditolak_rw', 'ditolak_verifikasi', 'ditolak_lurah'], true)),
            DeleteAction::make(),
        ];
    }

    private function jalankan(callable $callback, string $pesanSukses): void
    {
        try {
            $callback();
            Notification::make()->title($pesanSukses)->success()->send();
            $this->record->refresh();
            $this->redirect(SuratResource::getUrl('view', ['record' => $this->record]));
        } catch (ValidationException $exception) {
            Notification::make()
                ->title('Aksi gagal.')
                ->body(collect($exception->errors())->flatten()->first())
                ->danger()
                ->send();
        }
    }
}
