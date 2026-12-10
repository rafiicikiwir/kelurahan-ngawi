<?php

namespace App\Filament\Resources\Rws\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RwInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data RW')
                ->schema([
                    TextEntry::make('nomor')
                        ->label('Nomor RW'),
                    TextEntry::make('rts_count')
                        ->label('Jumlah RT')
                        ->state(fn ($record) => $record->rts()->count()),
                    TextEntry::make('users_count')
                        ->label('Jumlah Pengguna')
                        ->state(fn ($record) => $record->users()->count()),
                ])
                ->columns(2),
        ]);
    }
}
