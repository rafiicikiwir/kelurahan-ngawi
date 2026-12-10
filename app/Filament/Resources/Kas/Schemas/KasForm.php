<?php

namespace App\Filament\Resources\Kas\Schemas;

use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;

class KasForm
{
    public static function configure(Schema $schema): Schema
    {
        $user = auth()->user();
        $isRt = $user?->rt_id !== null;
        $isRw = ! $isRt && $user?->rw_id !== null;

        $levelField = match (true) {
            $isRt => Hidden::make('level')->default('rt'),
            $isRw => Hidden::make('level')->default('rw'),
            default => Select::make('level')
                ->label('Tingkat Kas')
                ->options([
                    'kelurahan' => 'Kelurahan',
                    'rw' => 'RW',
                    'rt' => 'RT',
                ])
                ->live()
                ->required(),
        };

        $rwField = match (true) {
            $isRt, $isRw => Hidden::make('rw_id')->default($user->rw_id),
            default => Select::make('rw_id')
                ->label('RW')
                ->validationAttribute('RW')
                ->relationship('rw', 'nomor')
                ->getOptionLabelFromRecordUsing(fn ($record): string => 'RW '.$record->nomor)
                ->searchable(['nomor'])
                ->preload()
                ->visible(fn (Get $get): bool => $get('level') === 'rw')
                ->required(fn (Get $get): bool => $get('level') === 'rw')
                ->unique(table: 'kas', column: 'rw_id', ignoreRecord: true, modifyRuleUsing: fn (Unique $rule): Unique => $rule->where('level', 'rw')),
        };

        $rtField = match (true) {
            $isRt => Hidden::make('rt_id')->default($user->rt_id),
            $isRw => Hidden::make('rt_id')->default(null),
            default => Select::make('rt_id')
                ->label('RT')
                ->validationAttribute('RT')
                ->relationship('rt', 'nomor')
                ->getOptionLabelFromRecordUsing(fn ($record): string => 'RT '.$record->nomor.' / RW '.($record->rw?->nomor ?? '-'))
                ->searchable(['nomor'])
                ->preload()
                ->visible(fn (Get $get): bool => $get('level') === 'rt')
                ->required(fn (Get $get): bool => $get('level') === 'rt')
                ->unique(table: 'kas', column: 'rt_id', ignoreRecord: true),
        };

        return $schema->components([
            Section::make('Data Kas')
                ->schema([
                    $levelField,
                    TextInput::make('nama')
                        ->label('Nama Kas')
                        ->placeholder('Contoh: Kas RT 001')
                        ->required()
                        ->maxLength(255),
                    $rwField,
                    $rtField,
                    TextInput::make('saldo_awal')
                        ->label('Saldo Awal')
                        ->placeholder('0')
                        ->helperText('Saldo awal kas saat dicatat, tanpa titik atau koma')
                        ->numeric()
                        ->default(0)
                        ->prefix('Rp')
                        ->required(),
                ])
                ->columns(2),
        ]);
    }
}
