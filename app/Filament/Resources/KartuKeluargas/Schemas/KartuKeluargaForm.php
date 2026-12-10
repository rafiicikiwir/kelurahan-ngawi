<?php

namespace App\Filament\Resources\KartuKeluargas\Schemas;

use App\Support\AksesWilayah;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class KartuKeluargaForm
{
    public static function configure(Schema $schema): Schema
    {
        $user = auth()->user();
        $isRt = $user?->hasRole('rt') ?? false;

        $rtField = $isRt
            ? Hidden::make('rt_id')->default($user->rt_id)
            : Select::make('rt_id')
                ->label('RT')
                ->validationAttribute('RT')
                ->relationship('rt', 'nomor', fn (Builder $query): Builder => AksesWilayah::batasiRt($query))
                ->getOptionLabelFromRecordUsing(fn ($record): string => 'RT '.$record->nomor.' / RW '.($record->rw?->nomor ?? '-'))
                ->searchable(['nomor'])
                ->preload()
                ->required();

        return $schema->components([
            Section::make('Data Kartu Keluarga')
                ->icon('heroicon-o-home')
                ->description('Nomor KK, wilayah, dan alamat tinggal')
                ->schema([
                    TextInput::make('no_kk')
                        ->label('Nomor KK')
                        ->placeholder('16 digit angka')
                        ->helperText('16 digit angka tanpa spasi')
                        ->tel()
                        ->inputMode('numeric')
                        ->mask('9999999999999999')
                        ->minLength(16)
                        ->maxLength(16)
                        ->rule('digits:16')
                        ->unique(ignoreRecord: true)
                        ->required()
                        ->columnSpanFull(),
                    Select::make('status_kk')
                        ->label('Status KK')
                        ->options(['kelurahan' => 'KK Kelurahan', 'luar kelurahan' => 'KK Luar Kelurahan'])
                        ->live()
                        ->required(),
                    $rtField,
                    Textarea::make('alamat_tinggal')
                        ->label('Alamat Tinggal')
                        ->placeholder('Alamat tempat tinggal saat ini')
                        ->required()
                        ->rows(3)
                        ->columnSpanFull(),
                    Textarea::make('alamat_asal')
                        ->label('Alamat Asal')
                        ->placeholder('Alamat asal sebelum pindah')
                        ->required(fn (Get $get): bool => $get('status_kk') === 'luar kelurahan')
                        ->visible(fn (Get $get): bool => $get('status_kk') === 'luar kelurahan')
                        ->rows(3)
                        ->columnSpanFull(),
                ])
                ->columns(2),
        ]);
    }
}
