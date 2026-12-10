<?php

namespace App\Filament\Pages;

use App\Models\User;
use App\Services\StatistikService;
use App\Support\AksesWilayah;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\DB;
use UnitEnum;

class LaporanKartuKeluarga extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected string $view = 'filament.pages.laporan-kartu-keluarga';

    protected static ?string $navigationLabel = 'Laporan Kartu Keluarga';

    protected static ?string $title = 'Laporan Kartu Keluarga';

    protected static string|UnitEnum|null $navigationGroup = 'Laporan';

    protected static ?int $navigationSort = 2;

    public ?int $rw_id = null;

    public ?int $rt_id = null;

    public static function canAccess(): bool
    {
        return auth()->user()?->can('View:LaporanKartuKeluarga') ?? false;
    }

    public function getStatistik(): array
    {
        $service = app(StatistikService::class)->batasiWilayah($this->rtIds());

        return [
            'total_aktif' => $service->totalKartuKeluargaAktif(),
            'per_status' => $service->kartuKeluargaPerStatus(),
            'per_status_kk' => $service->kartuKeluargaPerStatusKK(),
            'rata_rata_anggota' => $service->rataRataAnggotaPerKK(),
        ];
    }

    /**
     * @return array<int>|null
     */
    protected function rtIds(): ?array
    {
        $user = auth()->user();
        abort_unless($user instanceof User, 403);

        $cakupan = AksesWilayah::rtIdsCakupan($user);

        if ($this->rt_id !== null) {
            abort_if($cakupan !== null && ! in_array($this->rt_id, $cakupan, true), 403);

            return [$this->rt_id];
        }

        if ($this->rw_id !== null) {
            $rtIds = DB::table('rts')
                ->where('rw_id', $this->rw_id)
                ->pluck('id')
                ->map(fn ($id): int => (int) $id)
                ->all();

            if ($cakupan !== null) {
                $rtIds = array_values(array_intersect($rtIds, $cakupan));
                abort_if($rtIds === [], 403);
            }

            return $rtIds;
        }

        return null;
    }

    public function getRwOptions(): array
    {
        $user = auth()->user();
        abort_unless($user instanceof User, 403);

        $cakupan = AksesWilayah::rtIdsCakupan($user);

        if ($cakupan === []) {
            return [];
        }

        $query = DB::table('rws');

        if ($cakupan !== null) {
            $rwIds = DB::table('rts')->whereIn('id', $cakupan)->pluck('rw_id');
            $query->whereIn('id', $rwIds);
        }

        return $query->orderBy('nomor')->pluck('nomor', 'id')->all();
    }

    public function getRtOptions(): array
    {
        $user = auth()->user();
        abort_unless($user instanceof User, 403);

        return DB::table('rts')
            ->when(
                AksesWilayah::rtIdsCakupan($user) !== null,
                fn ($query) => $query->whereIn('id', AksesWilayah::rtIdsCakupan($user))
            )
            ->when($this->rw_id !== null, fn ($query) => $query->where('rw_id', $this->rw_id))
            ->orderBy('nomor')
            ->pluck('nomor', 'id')
            ->all();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('cetak')
                ->label('Cetak / PDF')
                ->icon('heroicon-o-printer')
                ->url(fn () => route('laporan.kartu-keluarga', $this->filterQuery()))
                ->openUrlInNewTab(),
            Action::make('excel')
                ->label('Ekspor Excel')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->url(fn () => route('laporan.kartu-keluarga.excel', $this->filterQuery())),
        ];
    }

    /**
     * @return array<string, int>
     */
    protected function filterQuery(): array
    {
        return array_filter([
            'rt_id' => $this->rt_id,
            'rw_id' => $this->rw_id,
        ], fn ($value) => $value !== null);
    }
}
