<?php

namespace App\Filament\Resources\KartuKeluargas\RelationManagers;

use App\Actions\ManageAnggotaKeluarga;
use App\Filament\Resources\Penduduks\Schemas\PendudukForm;
use App\Models\AnggotaKeluarga;
use App\Models\Penduduk;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Unique;

class AnggotaKeluargasRelationManager extends RelationManager
{
    protected static string $relationship = 'anggotaKeluargas';

    public function isReadOnly(): bool
    {
        return parent::isReadOnly() || ! auth()->user()?->can('Update:KartuKeluarga');
    }

    public function form(Schema $schema): Schema
    {
        $kk = $this->getOwnerRecord();

        return $schema->components([
            Select::make('penduduk_id')
                ->label('Penduduk')
                ->options(fn (): array => Penduduk::query()
                    ->where('rt_id', $kk->rt_id)
                    ->where('is_active', true)
                    ->whereDoesntHave('anggotaAktif')
                    ->get()
                    ->mapWithKeys(fn (Penduduk $p): array => [
                        $p->id => $p->nama.($p->nik ? " (NIK: {$p->nik})" : ' (Belum ada NIK)'),
                    ])
                    ->all())
                ->searchable()
                ->required()
                ->preload(),
            Select::make('hubungan')->label('Hubungan')->options(['kepala keluarga' => 'Kepala keluarga', 'suami' => 'Suami', 'istri' => 'Istri', 'anak' => 'Anak', 'menantu' => 'Menantu', 'cucu' => 'Cucu', 'orang tua' => 'Orang tua', 'mertua' => 'Mertua', 'famili lain' => 'Famili lain', 'pembantu' => 'Pembantu', 'lainnya' => 'Lainnya'])->required(),
            DatePicker::make('tanggal_masuk')
                ->label('Tanggal masuk')
                ->default(now())
                ->required()
                ->unique(
                    table: 'anggota_keluargas',
                    column: 'tanggal_masuk',
                    ignoreRecord: true,
                    modifyRuleUsing: fn (Unique $rule, Get $get): Unique => $rule
                        ->where('kartu_keluarga_id', $kk->id)
                        ->where('penduduk_id', $get('penduduk_id')),
                ),
        ]);
    }

    public function table(Table $table): Table
    {
        $kk = $this->getOwnerRecord();

        return $table->columns([
            TextColumn::make('penduduk.nama')->label('Nama')->searchable(),
            TextColumn::make('penduduk.nik')->label('NIK'),
            TextColumn::make('hubungan')->label('Hubungan'),
            TextColumn::make('tanggal_masuk')->label('Tanggal masuk')->date('d-m-Y'),
            TextColumn::make('tanggal_keluar')->label('Tanggal keluar')->date('d-m-Y')->placeholder('-'),
        ])->headerActions($this->isReadOnly() ? [] : [
            CreateAction::make()
                ->label('Pilih Penduduk Yang Sudah Ada')
                ->modalHeading('Pilih Penduduk untuk Masuk ke KK Ini')
                ->modalSubmitActionLabel('Masukkan ke KK')
                ->using(function (array $data) use ($kk): AnggotaKeluarga {
                    return app(ManageAnggotaKeluarga::class)->add($kk, Penduduk::findOrFail($data['penduduk_id']), $data['hubungan'], $data['tanggal_masuk']);
                }),
            Action::make('buatPendudukBaru')
                ->label('+ Warga Baru (Belum Terdaftar)')
                ->icon('heroicon-o-user-plus')
                ->color('success')
                ->modalHeading('Daftarkan Warga Baru Langsung ke KK Ini')
                ->modalDescription('Isi biodata warga baru. Warga otomatis terdaftar dan langsung masuk sebagai anggota keluarga KK ini.')
                ->modalSubmitActionLabel('Simpan & Masukkan ke KK')
                ->modalWidth('2xl')
                ->model(Penduduk::class)
                ->form([
                    Select::make('hubungan')
                        ->label('Hubungan dalam Keluarga')
                        ->options([
                            'kepala keluarga' => 'Kepala Keluarga',
                            'suami' => 'Suami',
                            'istri' => 'Istri',
                            'anak' => 'Anak',
                            'menantu' => 'Menantu',
                            'cucu' => 'Cucu',
                            'orang tua' => 'Orang Tua',
                            'mertua' => 'Mertua',
                            'famili lain' => 'Famili Lain',
                            'pembantu' => 'Pembantu',
                            'lainnya' => 'Lainnya',
                        ])
                        ->default('anak')
                        ->required()
                        ->columnSpanFull(),
                    ...PendudukForm::sections($kk->rt_id),
                ])
                ->action(function (array $data) use ($kk): void {
                    $hubungan = $data['hubungan'] ?? 'lainnya';
                    unset($data['hubungan']);

                    $penduduk = Penduduk::create($data);
                    app(ManageAnggotaKeluarga::class)->add($kk, $penduduk, $hubungan, now()->toDateString());

                    Notification::make()
                        ->title('Berhasil Menambahkan Warga Baru')
                        ->body("Warga '{$penduduk->nama}' telah didaftarkan dan langsung masuk sebagai anggota KK.")
                        ->success()
                        ->send();
                }),
        ])->recordActions($this->isReadOnly() ? [] : [
            Action::make('keluarkan')
                ->label('Keluarkan')
                ->visible(fn (AnggotaKeluarga $record): bool => $record->aktif_penduduk_id !== null)
                ->schema([
                    DatePicker::make('tanggal_keluar')->label('Tanggal keluar')->default(now())->required(),
                    Textarea::make('alasan_keluar')->label('Alasan keluar')->rows(2),
                    Select::make('kepala_baru_id')
                        ->label('Kepala keluarga baru (bila perlu)')
                        ->visible(fn (AnggotaKeluarga $record): bool => $record->hubungan === 'kepala keluarga' && $record->kartuKeluarga->anggotaAktif()->whereKeyNot($record->id)->exists())
                        ->options(fn (AnggotaKeluarga $record): array => $record->kartuKeluarga->anggotaAktif()->whereKeyNot($record->id)->with('penduduk')->get()->pluck('penduduk.nama', 'penduduk_id')->all()),
                ])->action(function (AnggotaKeluarga $record, array $data): void {
                    app(ManageAnggotaKeluarga::class)->remove($record, $data['tanggal_keluar'], $data['alasan_keluar'] ?? null, filled($data['kepala_baru_id'] ?? null) ? Penduduk::findOrFail($data['kepala_baru_id']) : null);
                }),
        ]);
    }
}
