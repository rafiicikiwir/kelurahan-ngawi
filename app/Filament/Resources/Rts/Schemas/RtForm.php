<?php

namespace App\Filament\Resources\Rts\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;

class RtForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data RT')
                ->schema([
                    Select::make('rw_id')
                        ->label('RW')
                        ->validationAttribute('RW')
                        ->relationship('rw', 'nomor')
                        ->required(),
                    TextInput::make('nomor')
                        ->label('Nomor RT')
                        ->placeholder('Contoh: 001')
                        ->helperText('Maksimal 3 digit angka')
                        ->required()
                        ->maxLength(3)
                        ->unique(
                            table: 'rts',
                            column: 'nomor',
                            ignoreRecord: true,
                            modifyRuleUsing: fn (Unique $rule, Get $get): Unique => $rule->where('rw_id', $get('rw_id')),
                        ),
                ])
                ->columns(2),
        ]);
    }
}
