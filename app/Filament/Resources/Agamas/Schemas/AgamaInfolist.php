<?php

namespace App\Filament\Resources\Agamas\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AgamaInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Agama')
                ->schema([
                    TextEntry::make('nama')
                        ->label('Nama Agama'),
                ])
                ->columns(1),
        ]);
    }
}
