<?php

namespace App\Filament\Widgets;

use App\Services\StatistikService;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/**
 * Widget khusus role RW: statistik RW.
 */
class DashboardRwStats extends BaseWidget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth()->user()?->hasRole('rw') ?? false;
    }

    protected function getStats(): array
    {
        $service = app(StatistikService::class);

        return [
            Stat::make('Penduduk Aktif', number_format($service->totalPendudukAktif()))
                ->description('Wilayah RW Anda')
                ->descriptionIcon('heroicon-m-users')
                ->icon('heroicon-o-users')
                ->color('primary'),
            Stat::make('KK Aktif', number_format($service->totalKartuKeluargaAktif()))
                ->description('Wilayah RW Anda')
                ->descriptionIcon('heroicon-m-home')
                ->icon('heroicon-o-home')
                ->color('success'),
            Stat::make('Saldo Kas RW', 'Rp '.number_format($service->saldoKas('rw'), 0, ',', '.'))
                ->description('Saldo terkini')
                ->descriptionIcon('heroicon-m-banknotes')
                ->icon('heroicon-o-banknotes')
                ->color('warning'),
        ];
    }
}
