<?php

namespace App\Filament\Resources\Kematians\Tables;

use App\Actions\CancelEvent;
use App\Models\Kematian;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class KematiansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('penduduk.nama')
                    ->label('Nama Penduduk')
                    ->searchable(),
                TextColumn::make('penduduk.nik')
                    ->label('NIK')
                    ->searchable(),
                TextColumn::make('kartuKeluarga.no_kk')
                    ->label('No KK')
                    ->searchable(),
                TextColumn::make('tanggal_meninggal')
                    ->label('Tanggal Meninggal')
                    ->date('d-m-Y')
                    ->sortable(),
                TextColumn::make('tempat_meninggal')
                    ->label('Tempat'),
                TextColumn::make('penyebab')
                    ->label('Penyebab'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->state(fn (Kematian $record): string => $record->dibatalkan_pada ? 'Dibatalkan' : 'Aktif')
                    ->color(fn (string $state): string => $state === 'Dibatalkan' ? 'danger' : 'success'),
            ])
            ->filters([
                Filter::make('aktif')
                    ->label('Hanya yang Aktif')
                    ->query(fn (Builder $query): Builder => $query->whereNull('dibatalkan_pada'))
                    ->toggle(),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('batalkan')
                    ->label('Batalkan')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (Kematian $record): bool => ! $record->dibatalkan_pada && (auth()->user()?->can('peristiwa.koreksi') ?? false))
                    ->form([
                        Textarea::make('alasan')
                            ->label('Alasan Pembatalan')
                            ->required(),
                    ])
                    ->action(function (Kematian $record, array $data): void {
                        app(CancelEvent::class)->execute($record, $data['alasan']);
                        Notification::make()->title('Catatan kematian berhasil dibatalkan')->success()->send();
                    }),
                DeleteAction::make(),
            ]);
    }
}
