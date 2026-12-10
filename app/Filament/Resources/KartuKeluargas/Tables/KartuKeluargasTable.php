<?php

namespace App\Filament\Resources\KartuKeluargas\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class KartuKeluargasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('no_kk')
                    ->label('Nomor KK')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('status_kk')
                    ->label('Status KK')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => $state === 'kelurahan' ? 'KK Kelurahan' : 'KK Luar Kelurahan'),
                TextColumn::make('rt.nomor')
                    ->label('RT')
                    ->placeholder('-'),
                TextColumn::make('kepala')
                    ->label('Kepala Keluarga')
                    ->state(fn ($record): string => $record->anggotaAktif()
                        ->where('hubungan', 'kepala keluarga')
                        ->with('penduduk')
                        ->first()?->penduduk?->nama ?? '-'),
                TextColumn::make('anggota_aktif_count')
                    ->label('Jumlah Anggota')
                    ->counts('anggotaAktif')
                    ->alignCenter(),
                TextColumn::make('alamat_tinggal')
                    ->label('Alamat Tinggal')
                    ->limit(30)
                    ->toggleable(isToggledHiddenByDefault: true),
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
                SelectFilter::make('status_kk')
                    ->label('Status KK')
                    ->options([
                        'kelurahan' => 'KK Kelurahan',
                        'luar kelurahan' => 'KK Luar Kelurahan',
                    ]),
                SelectFilter::make('rt_id')
                    ->label('RT')
                    ->relationship('rt', 'nomor')
                    ->searchable()
                    ->preload(),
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
                    ->visible(fn ($record): bool => (bool) auth()->user()?->can('delete', $record)),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('no_kk');
    }
}
