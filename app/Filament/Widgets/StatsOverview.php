<?php

namespace App\Filament\Widgets;

use App\Services\StatistikService;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/**
 * Widget dashboard Admin: ringkasan seluruh kelurahan.
 */
class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth()->user()?->hasAnyRole(['super_admin', 'admin']) ?? false;
    }

    protected function getStats(): array
    {
        $service = app(StatistikService::class);

        return [
            Stat::make('Penduduk Aktif', number_format($service->totalPendudukAktif()))
                ->description('Seluruh kelurahan')
                ->descriptionIcon('heroicon-m-users')
                ->icon('heroicon-o-users')
                ->color('primary'),
            Stat::make('Kartu Keluarga Aktif', number_format($service->totalKartuKeluargaAktif()))
                ->description('Seluruh kelurahan')
                ->descriptionIcon('heroicon-m-home')
                ->icon('heroicon-o-home')
                ->color('success'),
            Stat::make('Kelahiran Bulan Ini', number_format($service->kelahiranBulanIni()))
                ->description('Peristiwa bulan berjalan')
                ->descriptionIcon('heroicon-m-cake')
                ->icon('heroicon-o-cake')
                ->color('info'),
            Stat::make('Kematian Bulan Ini', number_format($service->kematianBulanIni()))
                ->description('Peristiwa bulan berjalan')
                ->descriptionIcon('heroicon-m-x-circle')
                ->icon('heroicon-o-x-circle')
                ->color('danger'),
            Stat::make('Mutasi Bulan Ini', number_format($service->mutasiBulanIni()))
                ->description('Pindah datang & keluar')
                ->descriptionIcon('heroicon-m-arrow-path')
                ->icon('heroicon-o-arrow-path')
                ->color('warning'),
            Stat::make('Saldo Kas Kelurahan', 'Rp '.number_format($service->saldoKas('kelurahan'), 0, ',', '.'))
                ->description('Saldo terkini')
                ->descriptionIcon('heroicon-m-banknotes')
                ->icon('heroicon-o-banknotes')
                ->color('gray'),
        ];
    }
}
