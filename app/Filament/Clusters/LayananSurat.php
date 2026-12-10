<?php

namespace App\Filament\Clusters;

use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class LayananSurat extends Cluster
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    protected static string|UnitEnum|null $navigationGroup = 'Layanan Surat';

    protected static ?string $navigationLabel = 'Layanan Surat';

    protected static ?int $navigationSort = 2;

    protected static ?string $clusterBreadcrumb = 'Layanan Surat';
}
