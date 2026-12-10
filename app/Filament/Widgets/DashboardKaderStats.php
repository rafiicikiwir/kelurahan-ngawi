<?php

namespace App\Filament\Widgets;

use App\Models\KartuKeluarga;
use App\Services\StatistikService;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/**
 * Widget khusus role Kader: ringkasan wilayah binaan (RW/RT sesuai penugasan).
 */
class DashboardKaderStats extends BaseWidget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth()->user()?->hasRole('kader') ?? false;
    }

    protected function getStats(): array
    {
        $service = app(StatistikService::class);
        $user = auth()->user();

        $wilayah = match (true) {
            $user?->rt_id !== null => 'Wilayah RT Anda',
            $user?->rw_id !== null => 'Wilayah RW Anda',
            default => 'Seluruh kelurahan',
        };

        $kkAktif = $service->totalKartuKeluargaAktif();
        $totalAnggota = KartuKeluarga::query()
            ->where('is_active', true)
            ->withCount(['anggotaAktif'])
            ->get()
            ->sum('anggota_aktif_count');

        $rataAnggota = $kkAktif > 0 ? round($totalAnggota / $kkAktif, 1) : 0;

        return [
            Stat::make('Penduduk Aktif', number_format($service->totalPendudukAktif()))
                ->description($wilayah)
                ->descriptionIcon('heroicon-m-users')
                ->icon('heroicon-o-users')
                ->color('primary'),
            Stat::make('Kartu Keluarga Aktif', number_format($kkAktif))
                ->description($wilayah)
                ->descriptionIcon('heroicon-m-home')
                ->icon('heroicon-o-home')
                ->color('success'),
            Stat::make('Rata-rata Anggota / KK', number_format($rataAnggota, 1, ',', '.'))
                ->description('Per keluarga aktif')
                ->descriptionIcon('heroicon-m-user-group')
                ->icon('heroicon-o-user-group')
                ->color('info'),
        ];
    }
}
