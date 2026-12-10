<?php

namespace App\Filament\Resources\Pekerjaans\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PekerjaanInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Pekerjaan')
                ->schema([
                    TextEntry::make('nama')
                        ->label('Nama Pekerjaan'),
                ])
                ->columns(1),
        ]);
    }
}
