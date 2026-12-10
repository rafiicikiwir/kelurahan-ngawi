<?php

namespace App\Filament\Resources\Penduduks\Schemas;

use App\Support\AksesWilayah;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class PendudukForm
{
    public static function configure(Schema $schema, ?int $lockedRtId = null): Schema
    {
        return $schema->components(self::sections($lockedRtId));
    }

    /** @return array<Section> */
    public static function sections(?int $lockedRtId = null): array
    {
        $user = auth()->user();
        $isRt = $user?->hasRole('rt') ?? false;
        $rtTerkunci = $lockedRtId ?? ($isRt ? $user->rt_id : null);

        $rtField = ($isRt || $rtTerkunci !== null)
            ? Hidden::make('rt_id')->default($rtTerkunci)
            : Select::make('rt_id')
                ->label('RT')
                ->validationAttribute('RT')
                ->relationship('rt', 'nomor', fn (Builder $query): Builder => AksesWilayah::batasiRt($query))
                ->getOptionLabelFromRecordUsing(fn ($record): string => 'RT '.$record->nomor.' / RW '.($record->rw?->nomor ?? '-'))
                ->searchable(['nomor'])
                ->preload()
                ->required();

        return [
            Section::make('Identitas Diri')
                ->icon('heroicon-o-identification')
                ->description('Data pribadi dan identitas kependudukan')
                ->schema([
                    Select::make('nik_status')
                        ->label('Status NIK')
                        ->options(['terbit' => 'Terbit', 'belum terbit' => 'Belum Terbit'])
                        ->live()
                        ->required(),
                    TextInput::make('nik')
                        ->label('NIK')
                        ->validationAttribute('NIK')
                        ->placeholder('16 digit angka')
                        ->helperText('Nomor Induk Kependudukan sesuai KTP')
                        ->tel()
                        ->inputMode('numeric')
                        ->mask('9999999999999999')
                        ->minLength(16)
                        ->maxLength(16)
                        ->rule('digits:16')
                        ->unique(ignoreRecord: true)
                        ->nullable(fn (Get $get): bool => $get('nik_status') === 'belum terbit'),
                    TextInput::make('nama')
                        ->label('Nama Lengkap')
                        ->placeholder('Contoh: Budi Santoso')
                        ->required()
                        ->maxLength(255),
                    Select::make('jenis_kelamin')
                        ->label('Jenis Kelamin')
                        ->options(['L' => 'Laki-laki', 'P' => 'Perempuan'])
                        ->required(),
                    TextInput::make('tempat_lahir')
                        ->label('Tempat Lahir')
                        ->placeholder('Contoh: Ngawi')
                        ->required(),
                    DatePicker::make('tanggal_lahir')
                        ->label('Tanggal Lahir')
                        ->displayFormat('d-m-Y')
                        ->maxDate(now())
                        ->required(),
                ])
                ->columns(2),
            Section::make('Data Sosial')
                ->icon('heroicon-o-academic-cap')
                ->description('Agama, pendidikan, pekerjaan, dan status perkawinan')
                ->schema([
                    Select::make('agama_id')
                        ->label('Agama')
                        ->relationship('agama', 'nama')
                        ->searchable()
                        ->preload(),
                    Select::make('status_perkawinan')
                        ->label('Status Perkawinan')
                        ->options(['belum kawin' => 'Belum kawin', 'kawin' => 'Kawin', 'cerai hidup' => 'Cerai hidup', 'cerai mati' => 'Cerai mati'])
                        ->required(),
                    Select::make('pendidikan_id')
                        ->label('Pendidikan')
                        ->relationship('pendidikan', 'nama')
                        ->searchable()
                        ->preload(),
                    Select::make('pekerjaan_id')
                        ->label('Pekerjaan')
                        ->relationship('pekerjaan', 'nama')
                        ->searchable()
                        ->preload(),
                    Select::make('golongan_darah')
                        ->label('Golongan Darah')
                        ->options([
                            'A' => 'A',
                            'B' => 'B',
                            'AB' => 'AB',
                            'O' => 'O',
                        ])
                        ->native(false),
                    TextInput::make('no_hp')
                        ->label('Nomor HP')
                        ->placeholder('Contoh: 081234567890')
                        ->tel(),
                    TextInput::make('email')
                        ->label('Email')
                        ->placeholder('Contoh: nama@email.com')
                        ->email(),
                ])
                ->columns(2),
            Section::make('Data Wilayah')
                ->icon('heroicon-o-map-pin')
                ->description('Wilayah domisili dan status kependudukan')
                ->schema([
                    $rtField,
                    Select::make('status_domisili')
                        ->label('Status Domisili')
                        ->options(['tetap' => 'Tetap', 'sementara' => 'Sementara', 'pindah' => 'Pindah', 'meninggal' => 'Meninggal'])
                        ->default('tetap')
                        ->required(),
                    DatePicker::make('tanggal_masuk')
                        ->label('Tanggal Masuk')
                        ->displayFormat('d-m-Y'),
                ])
                ->columns(2),
        ];
    }
}
