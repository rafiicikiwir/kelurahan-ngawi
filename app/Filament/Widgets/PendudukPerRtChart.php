<?php

namespace App\Filament\Widgets;

use App\Services\StatistikService;
use Filament\Widgets\ChartWidget;

/**
 * Perbandingan penduduk dan KK antar RT dalam RW (dashboard RW).
 */
class PendudukPerRtChart extends ChartWidget
{
    protected ?string $heading = 'Perbandingan Antar RT';

    protected ?string $description = 'Jumlah penduduk dan KK aktif per RT';

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected ?string $maxHeight = '280px';

    public static function canView(): bool
    {
        return auth()->user()?->hasRole('rw') ?? false;
    }

    protected function getData(): array
    {
        $user = auth()->user();
        $data = app(StatistikService::class)->statistikPerRT($user->rw_id);

        return [
            'datasets' => [
                [
                    'label' => 'Penduduk Aktif',
                    'data' => array_map(fn ($rt) => $rt['penduduk'], $data),
                    'backgroundColor' => '#10b981',
                    'borderRadius' => 6,
                    'borderSkipped' => false,
                ],
                [
                    'label' => 'KK Aktif',
                    'data' => array_map(fn ($rt) => $rt['kk'], $data),
                    'backgroundColor' => '#f59e0b',
                    'borderRadius' => 6,
                    'borderSkipped' => false,
                ],
            ],
            'labels' => array_map(fn ($rt) => 'RT '.$rt['rt'], $data),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => ['position' => 'top'],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => ['precision' => 0],
                    'grid' => ['color' => 'rgba(148,163,184,0.15)'],
                ],
                'x' => [
                    'grid' => ['display' => false],
                ],
            ],
            'maintainAspectRatio' => false,
        ];
    }
}
