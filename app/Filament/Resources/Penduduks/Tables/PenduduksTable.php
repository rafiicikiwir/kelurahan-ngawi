<?php

namespace App\Filament\Resources\Penduduks\Tables;

use App\Models\Penduduk;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;

class PenduduksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nik')
                    ->label('NIK')
                    ->searchable()
                    ->placeholder('-')
                    ->formatStateUsing(fn (?string $state): string => self::nik($state)),
                TextColumn::make('nama')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('jenis_kelamin')
                    ->label('Jenis Kelamin')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => $state === 'L' ? 'Laki-laki' : 'Perempuan'),
                TextColumn::make('tanggal_lahir')
                    ->label('Tanggal Lahir')
                    ->date('d-m-Y')
                    ->sortable(),
                TextColumn::make('umur')
                    ->label('Umur')
                    ->state(fn (Penduduk $record): int => $record->tanggal_lahir?->age ?? 0)
                    ->suffix(' tahun'),
                TextColumn::make('rt.nomor')
                    ->label('RT')
                    ->placeholder('-'),
                TextColumn::make('pekerjaan.nama')
                    ->label('Pekerjaan')
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('status_domisili')
                    ->label('Status Domisili')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d-m-Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('rt_id')
                    ->label('RT')
                    ->relationship('rt', 'nomor')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('rw')
                    ->label('RW')
                    ->relationship('rt.rw', 'nomor')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('jenis_kelamin')
                    ->label('Jenis Kelamin')
                    ->options([
                        'L' => 'Laki-laki',
                        'P' => 'Perempuan',
                    ]),
                SelectFilter::make('status_domisili')
                    ->label('Status Domisili')
                    ->options([
                        'tetap' => 'Tetap',
                        'sementara' => 'Sementara',
                        'pindah' => 'Pindah',
                        'meninggal' => 'Meninggal',
                    ]),
                SelectFilter::make('kelompok_umur')
                    ->label('Kelompok Umur')
                    ->options([
                        '0-4' => '0-4 tahun',
                        '5-14' => '5-14 tahun',
                        '15-24' => '15-24 tahun',
                        '25-44' => '25-44 tahun',
                        '45-59' => '45-59 tahun',
                        '60+' => '60 tahun ke atas',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        $kelompok = $data['value'] ?? null;

                        if (blank($kelompok)) {
                            return $query;
                        }

                        $batas = [
                            '0-4' => [0, 4],
                            '5-14' => [5, 14],
                            '15-24' => [15, 24],
                            '25-44' => [25, 44],
                            '45-59' => [45, 59],
                            '60+' => [60, 200],
                        ];

                        [$min, $max] = $batas[$kelompok];

                        return $query
                            ->whereDate('tanggal_lahir', '<=', now()->subYears($min)->toDateString())
                            ->whereDate('tanggal_lahir', '>=', now()->subYears($max + 1)->addDay()->toDateString());
                    }),
                Filter::make('tanggal_lahir')
                    ->label('Rentang Tanggal Lahir')
                    ->form([
                        DatePicker::make('dari')->label('Dari'),
                        DatePicker::make('sampai')->label('Sampai'),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when($data['dari'] ?? null, fn (Builder $q, $date): Builder => $q->whereDate('tanggal_lahir', '>=', $date))
                        ->when($data['sampai'] ?? null, fn (Builder $q, $date): Builder => $q->whereDate('tanggal_lahir', '<=', $date))),
                TernaryFilter::make('is_active')
                    ->label('Status Aktif')
                    ->placeholder('Semua')
                    ->trueLabel('Aktif')
                    ->falseLabel('Nonaktif'),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make()
                    ->visible(fn (Penduduk $record): bool => (bool) auth()->user()?->can('delete', $record))
                    ->using(fn (Penduduk $record): bool => self::hapusPenduduk($record)),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->using(function (Collection $records): void {
                            $records->each(fn (Penduduk $record) => self::hapusPenduduk($record));
                        }),
                ]),
            ])
            ->defaultSort('nama');
    }

    public static function hapusPenduduk(Penduduk $record): bool
    {
        try {
            return (bool) $record->delete();
        } catch (ValidationException $exception) {
            Notification::make()
                ->title('Penduduk tidak dapat dihapus.')
                ->body(collect($exception->errors())->flatten()->first())
                ->danger()
                ->send();

            return false;
        }
    }

    /**
     * NIK hanya ditampilkan lengkap untuk Admin; role lain mendapat NIK tersamar.
     */
    public static function nik(?string $nik): string
    {
        if ($nik === null) {
            return '-';
        }

        $user = auth()->user();

        if ($user?->hasAnyRole(['super_admin', 'admin'])) {
            return $nik;
        }

        return Penduduk::maskNik($nik) ?? '-';
    }
}
