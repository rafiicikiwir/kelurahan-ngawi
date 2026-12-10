<?php

namespace App\Filament\Resources\Pendidikans\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PendidikanInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Pendidikan')
                ->schema([
                    TextEntry::make('nama')
                        ->label('Nama Jenjang Pendidikan'),
                ])
                ->columns(1),
        ]);
    }
}
