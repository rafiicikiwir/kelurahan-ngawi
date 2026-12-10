<?php

namespace App\Filament\Resources\JenisSurats\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class JenisSuratInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identitas Jenis Surat')
                    ->schema([
                        TextEntry::make('kode')
                            ->label('Kode'),
                        TextEntry::make('nama')
                            ->label('Nama'),
                        TextEntry::make('level')
                            ->label('Tingkat')
                            ->badge()
                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                'rt' => 'RT',
                                'rw' => 'RW',
                                'kelurahan' => 'Kelurahan',
                                default => $state,
                            }),
                        TextEntry::make('format_ttd')
                            ->label('Format TTD')
                            ->badge()
                            ->formatStateUsing(fn (?string $state): string => match ($state) {
                                'mengetahui_rt' => 'Mengetahui RT',
                                'mengetahui_rw' => 'Mengetahui RW',
                                'mengetahui_rt_rw' => 'Mengetahui RT & RW',
                                default => 'Hanya Pejabat Penerbit',
                            }),
                        IconEntry::make('is_active')
                            ->label('Aktif')
                            ->boolean(),
                    ])
                    ->columns(2),
                Section::make('Template Surat')
                    ->schema([
                        TextEntry::make('template')
                            ->hiddenLabel()
                            ->columnSpanFull(),
                    ]),
                Section::make('Field Tambahan')
                    ->schema([
                        RepeatableEntry::make('field_tambahan')
                            ->hiddenLabel()
                            ->schema([
                                TextEntry::make('key')->label('Kunci'),
                                TextEntry::make('label')->label('Label'),
                            ])
                            ->columns(2),
                    ])
                    ->visible(fn ($record): bool => ! empty($record->field_tambahan)),
            ]);
    }
}
