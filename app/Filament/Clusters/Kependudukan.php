<?php

namespace App\Filament\Clusters;

use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class Kependudukan extends Cluster
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static string|UnitEnum|null $navigationGroup = 'Kependudukan';

    protected static ?string $navigationLabel = 'Penduduk';

    protected static ?int $navigationSort = 1;

    protected static ?string $clusterBreadcrumb = 'Kependudukan';
}
