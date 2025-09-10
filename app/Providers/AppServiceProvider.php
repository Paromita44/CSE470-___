<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\IncidentReport;
use App\Observers\IncidentReportObserver;

class AppServiceProvider extends ServiceProvider
{
    public function register() {}

    public function boot(): void
    {
        IncidentReport::observe(IncidentReportObserver::class);
    }
}
