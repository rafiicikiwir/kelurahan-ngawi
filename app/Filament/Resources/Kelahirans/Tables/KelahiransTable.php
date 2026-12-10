<?php

namespace App\Filament\Resources\Kelahirans\Tables;

use App\Actions\CancelEvent;
use App\Actions\UpdateBirthNik;
use App\Models\Kelahiran;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class KelahiransTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('penduduk.nama')
                    ->label('Nama Bayi')
                    ->searchable(),
                TextColumn::make('penduduk.nik')
                    ->label('NIK')
                    ->default('-')
                    ->searchable(),
                TextColumn::make('kartuKeluarga.no_kk')
                    ->label('No KK')
                    ->searchable(),
                TextColumn::make('ayah.nama')
                    ->label('Ayah')
                    ->default('-'),
                TextColumn::make('ibu.nama')
                    ->label('Ibu')
                    ->default('-'),
                TextColumn::make('anak_ke')
                    ->label('Anak Ke-'),
                TextColumn::make('penduduk.tanggal_lahir')
                    ->label('Tanggal Lahir')
                    ->date('d-m-Y'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->state(fn (Kelahiran $record): string => $record->dibatalkan_pada ? 'Dibatalkan' : 'Aktif')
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
                Action::make('isi_nik')
                    ->label('Isi NIK')
                    ->icon('heroicon-o-identification')
                    ->visible(fn (Kelahiran $record): bool => ! $record->dibatalkan_pada
                        && $record->penduduk?->nik_status === 'belum_terbit'
                        && (auth()->user()?->can('Update:Kelahiran') ?? false))
                    ->form([
                        TextInput::make('nik')
                            ->label('NIK 16 Digit')
                            ->required()
                            ->tel()
                            ->inputMode('numeric')
                            ->mask('9999999999999999')
                            ->minLength(16)
                            ->maxLength(16)
                            ->rule('digits:16'),
                        TextInput::make('nama')
                            ->label('Nama Bayi (bisa dikoreksi)')
                            ->default(fn (Kelahiran $record): string => $record->penduduk?->nama ?? ''),
                    ])
                    ->action(function (Kelahiran $record, array $data): void {
                        app(UpdateBirthNik::class)->execute($record->penduduk, $data['nik'], $data['nama'] ?? null);
                        Notification::make()->title('NIK berhasil disimpan')->success()->send();
                    }),
                Action::make('batalkan')
                    ->label('Batalkan')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (Kelahiran $record): bool => ! $record->dibatalkan_pada && (auth()->user()?->can('peristiwa.koreksi') ?? false))
                    ->form([
                        Textarea::make('alasan')
                            ->label('Alasan Pembatalan')
                            ->required(),
                    ])
                    ->action(function (Kelahiran $record, array $data): void {
                        app(CancelEvent::class)->execute($record, $data['alasan']);
                        Notification::make()->title('Kelahiran berhasil dibatalkan')->success()->send();
                    }),
                DeleteAction::make(),
            ]);
    }
}
