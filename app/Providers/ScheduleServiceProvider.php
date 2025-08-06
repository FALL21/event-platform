<?php

namespace App\Providers;

use App\Console\Commands\CleanupEvents;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\ServiceProvider;

class ScheduleServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Planifier le nettoyage des événements chaque nuit à 2h du matin
        Schedule::command(CleanupEvents::class)
            ->dailyAt('02:00')
            ->description('Clean up old events and pre-calculate statistics');
    }
}
