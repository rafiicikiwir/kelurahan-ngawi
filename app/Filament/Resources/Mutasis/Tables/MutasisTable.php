<?php

namespace App\Filament\Resources\Mutasis\Tables;

use App\Actions\CancelEvent;
use App\Models\Mutasi;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MutasisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('jenis')
                    ->label('Jenis')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pindah_datang' => 'Pindah Datang',
                        'pindah_rt' => 'Pindah RT',
                        default => 'Pindah Keluar',
                    })
                    ->color(fn (string $state): string => $state === 'pindah_datang' ? 'info' : 'warning'),
                TextColumn::make('kartuKeluarga.no_kk')
                    ->label('No KK')
                    ->searchable(),
                TextColumn::make('penduduks.nama')
                    ->label('Anggota Dimutasi')
                    ->bulleted()
                    ->placeholder('-'),
                TextColumn::make('tanggal_mutasi')
                    ->label('Tanggal Mutasi')
                    ->date('d-m-Y')
                    ->sortable(),
                TextColumn::make('alamat_baru')
                    ->label('Alamat Tujuan')
                    ->limit(40),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->state(fn (Mutasi $record): string => $record->dibatalkan_pada ? 'Dibatalkan' : 'Aktif')
                    ->color(fn (string $state): string => $state === 'Dibatalkan' ? 'danger' : 'success'),
            ])
            ->filters([
                SelectFilter::make('jenis')
                    ->label('Jenis Mutasi')
                    ->options([
                        'pindah_datang' => 'Pindah Datang',
                        'pindah_rt' => 'Pindah RT',
                        'pindah_keluar' => 'Pindah Keluar',
                    ]),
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
                    ->visible(fn (Mutasi $record): bool => ! $record->dibatalkan_pada && (auth()->user()?->can('peristiwa.koreksi') ?? false))
                    ->form([
                        Textarea::make('alasan')
                            ->label('Alasan Pembatalan')
                            ->required(),
                    ])
                    ->action(function (Mutasi $record, array $data): void {
                        app(CancelEvent::class)->execute($record, $data['alasan']);
                        Notification::make()->title('Mutasi berhasil dibatalkan')->success()->send();
                    }),
                DeleteAction::make(),
            ]);
    }
}
