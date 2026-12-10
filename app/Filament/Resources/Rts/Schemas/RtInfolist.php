<?php

namespace App\Filament\Resources\Rts\Schemas;

use App\Models\Penduduk;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RtInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data RT')
                ->schema([
                    TextEntry::make('nomor')
                        ->label('Nomor RT'),
                    TextEntry::make('rw.nomor')
                        ->label('RW'),
                    TextEntry::make('penduduks_count')
                        ->label('Jumlah Penduduk')
                        ->state(fn ($record) => Penduduk::query()->where('rt_id', $record->id)->count()),
                ])
                ->columns(2),
        ]);
    }
}
