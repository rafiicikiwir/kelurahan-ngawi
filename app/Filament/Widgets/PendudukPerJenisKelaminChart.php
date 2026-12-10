<?php

namespace App\Filament\Widgets;

use App\Services\StatistikService;
use Filament\Widgets\ChartWidget;

class PendudukPerJenisKelaminChart extends ChartWidget
{
    protected ?string $heading = 'Penduduk per Jenis Kelamin';

    protected ?string $description = 'Perbandingan jumlah laki-laki dan perempuan';

    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 1;

    protected ?string $maxHeight = '260px';

    public static function canView(): bool
    {
        return auth()->user()?->hasAnyRole(['super_admin', 'admin', 'lurah', 'rw', 'rt', 'kader']) ?? false;
    }

    protected function getData(): array
    {
        $data = app(StatistikService::class)->pendudukPerJenisKelamin();

        $labels = [];
        $values = [];

        foreach ($data as $jenisKelamin => $total) {
            $labels[] = $jenisKelamin === 'L' ? 'Laki-laki' : 'Perempuan';
            $values[] = $total;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Penduduk',
                    'data' => $values,
                    'backgroundColor' => ['#3B82F6', '#EC4899'],
                    'borderColor' => '#ffffff',
                    'borderWidth' => 3,
                    'hoverOffset' => 6,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'responsive' => true,
            'maintainAspectRatio' => false,
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
                    'labels' => [
                        'usePointStyle' => true,
                        'pointStyle' => 'circle',
                        'padding' => 16,
                        'font' => ['size' => 12],
                    ],
                ],
                'tooltip' => ['displayColors' => true],
            ],
            'layout' => ['padding' => 12],
            'cutout' => '65%',
        ];
    }
}
