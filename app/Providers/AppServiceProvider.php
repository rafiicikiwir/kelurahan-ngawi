<?php

namespace App\Providers;

use App\Support\ModelAuditLog;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        ModelAuditLog::register();
    }
}
