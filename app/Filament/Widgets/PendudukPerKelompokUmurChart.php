<?php

namespace App\Filament\Widgets;

use App\Services\StatistikService;
use Filament\Widgets\ChartWidget;

class PendudukPerKelompokUmurChart extends ChartWidget
{
    protected ?string $heading = 'Penduduk per Kelompok Umur';

    protected ?string $description = 'Sebaran jumlah penduduk berdasarkan rentang usia';

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 1;

    protected ?string $maxHeight = '260px';

    public static function canView(): bool
    {
        return auth()->user()?->hasAnyRole(['super_admin', 'admin', 'lurah', 'rw', 'rt', 'kader']) ?? false;
    }

    protected function getData(): array
    {
        $data = app(StatistikService::class)->pendudukPerKelompokUmur();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Penduduk',
                    'data' => array_values($data),
                    'backgroundColor' => '#10b981',
                    'borderRadius' => 6,
                    'borderSkipped' => false,
                ],
            ],
            'labels' => array_keys($data),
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
                'legend' => ['display' => false],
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
