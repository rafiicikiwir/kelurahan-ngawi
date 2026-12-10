<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'Dashboard';

    protected static ?string $navigationLabel = 'Dashboard';

    protected static ?int $navigationSort = -100;

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-home';
    }

    public function getWidgets(): array
    {
        return filament()->getWidgets();
    }

    public function getColumns(): int|array
    {
        return [
            'sm' => 1,
            'md' => 2,
            'xl' => 2,
        ];
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->is_active && auth()->user()->roles()->exists();
    }
}
