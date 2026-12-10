<?php

namespace App\Filament\Widgets;

use App\Services\StatistikService;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/**
 * Widget khusus Lurah: statistik kelurahan.
 */
class DashboardLurahStats extends BaseWidget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth()->user()?->hasRole('lurah') ?? false;
    }

    protected function getStats(): array
    {
        $service = app(StatistikService::class);
        $wilayah = $service->statistikWilayah();

        return [
            Stat::make('Penduduk Aktif', number_format($service->totalPendudukAktif()))
                ->description('Seluruh kelurahan')
                ->descriptionIcon('heroicon-m-users')
                ->icon('heroicon-o-users')
                ->color('primary'),
            Stat::make('KK Aktif', number_format($service->totalKartuKeluargaAktif()))
                ->description('Seluruh kelurahan')
                ->descriptionIcon('heroicon-m-home')
                ->icon('heroicon-o-home')
                ->color('success'),
            Stat::make('Jumlah RW', number_format($wilayah['rw']))
                ->description('Wilayah RW terdaftar')
                ->descriptionIcon('heroicon-m-map')
                ->icon('heroicon-o-map')
                ->color('info'),
            Stat::make('Jumlah RT', number_format($wilayah['rt']))
                ->description('Wilayah RT terdaftar')
                ->descriptionIcon('heroicon-m-map-pin')
                ->icon('heroicon-o-map-pin')
                ->color('info'),
            Stat::make('Rata-rata RT per RW', number_format($wilayah['rata_rata_rt_per_rw'], 2))
                ->description('Sebaran kepadatan wilayah')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->icon('heroicon-o-chart-bar')
                ->color('warning'),
            Stat::make('Saldo Kas Kelurahan', 'Rp '.number_format($service->saldoKas('kelurahan'), 0, ',', '.'))
                ->description('Saldo terkini')
                ->descriptionIcon('heroicon-m-banknotes')
                ->icon('heroicon-o-banknotes')
                ->color('gray'),
        ];
    }
}
